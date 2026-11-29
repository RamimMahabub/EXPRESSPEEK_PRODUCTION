<?php

namespace App\Services;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class GoogleDriveRateSyncService
{
    public function __construct(
        private MonthlyRateImportService $rateImportService
    ) {}

    /**
     * Download all carrier rate files from Google Drive and perform full import.
     *
     * @return array<string, mixed>
     */
    public function syncAll(): array
    {
        $credentialsPath = storage_path('app/google-credentials.json');
        if (!file_exists($credentialsPath)) {
            throw new RuntimeException("Google credentials file not found at: {$credentialsPath}");
        }

        $syncDir = storage_path('app/rate-sync/' . time() . '_' . uniqid());
        File::ensureDirectoryExists($syncDir);

        $pythonBinary = $this->resolvePythonBinary();
        $scriptPath   = base_path('download_drive_rates.py');

        if (!file_exists($scriptPath)) {
            throw new RuntimeException("Drive download script not found at: {$scriptPath}");
        }

        $command = escapeshellarg($pythonBinary)
            . ' ' . escapeshellarg($scriptPath)
            . ' --credentials ' . escapeshellarg($credentialsPath)
            . ' --output-dir ' . escapeshellarg($syncDir);

        $output = [];
        $returnCode = 0;
        exec($command . ' 2>&1', $output, $returnCode);

        if ($returnCode !== 0) {
            File::deleteDirectory($syncDir);
            throw new RuntimeException('Failed to download rate files from Google Drive: ' . implode("\n", $output));
        }

        // Find the last line of output which is the JSON mapping
        $jsonLine = '';
        for ($i = count($output) - 1; $i >= 0; $i--) {
            $line = trim($output[$i]);
            if (str_starts_with($line, '{') && str_ends_with($line, '}')) {
                $jsonLine = $line;
                break;
            }
        }

        $fileMap = json_decode($jsonLine, true);
        if (!is_array($fileMap)) {
            File::deleteDirectory($syncDir);
            throw new RuntimeException('Drive download script did not return a valid JSON mapping: ' . implode("\n", $output));
        }

        Log::info('Google Drive rates downloaded successfully', ['files' => array_keys($fileMap)]);

        try {
            $summary = $this->rateImportService->importFromExcelFiles(
                $fileMap['dhl_rate'] ?? null,
                $fileMap['dhl_zone'] ?? null,
                $fileMap['master'] ?? null,
                $fileMap['aramex_zone'] ?? null,
                $fileMap['aramex_upto10'] ?? null,
                $fileMap['aramex_above10'] ?? null,
                $fileMap['ups'] ?? null,
                $fileMap['ocs'] ?? null,
                $fileMap['tge'] ?? null,
                $fileMap['fedex_zone'] ?? null,
                $fileMap['fedex_below10'] ?? null,
                $fileMap['fedex_above10'] ?? null
            );
        } finally {
            // Clean up temporary download folder
            File::deleteDirectory($syncDir);
        }

        QuoteService::invalidatePricingDatasetCache();

        return $summary;
    }

    private function resolvePythonBinary(): string
    {
        $homeDirectory = dirname(base_path());
        $cpanelPythonBinaries = array_merge(
            glob($homeDirectory . '/virtualenv/python_app/*/bin/python') ?: [],
            glob($homeDirectory . '/virtualenv/python_runtime/*/bin/python') ?: []
        );

        $candidates = array_values(array_unique(array_filter([
            env('PYTHON_BINARY'),
            ...$cpanelPythonBinaries,
            '/usr/bin/python3',
            'python3',
            'python',
            'py',
        ])));

        foreach ($candidates as $candidate) {
            $output = [];
            $returnCode = 0;
            exec(escapeshellarg($candidate) . ' --version 2>&1', $output, $returnCode);

            if ($returnCode === 0) {
                return $candidate;
            }
        }

        return 'python';
    }
}
