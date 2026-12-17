<?php

namespace App\Support;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Throwable;

class SchemaGuard
{
    /** @var array<string, array<string, true>> */
    private static array $columnsCache = [];

    /** @var array<string, bool> */
    private static array $ensured = [];

    /**
     * Get cached column map for a table.
     *
     * @return array<string, true>
     */
    public static function columns(string $table): array
    {
        if (! isset(self::$columnsCache[$table])) {
            try {
                $list = Schema::getColumnListing($table);
                self::$columnsCache[$table] = array_fill_keys($list, true);
            } catch (Throwable) {
                self::$columnsCache[$table] = [];
            }
        }

        return self::$columnsCache[$table];
    }

    public static function hasColumn(string $table, string $column): bool
    {
        $cols = self::columns($table);

        return isset($cols[$column]);
    }

    public static function forget(string $table): void
    {
        unset(self::$columnsCache[$table]);
    }

    /**
     * Ensure sourcing_request_items has the quantity column (self-healing if migrations were skipped on deploy).
     */
    public static function ensureSourcingRequestItemsColumns(): bool
    {
        $table = 'sourcing_request_items';
        if (self::hasColumn($table, 'quantity')) {
            return true;
        }

        if (! empty(self::$ensured[$table])) {
            return false;
        }
        self::$ensured[$table] = true;

        try {
            Schema::table($table, function (Blueprint $blueprint) use ($table): void {
                if (! Schema::hasColumn($table, 'quantity')) {
                    $blueprint->unsignedInteger('quantity')->default(1)->after('product_description');
                }
            });
            self::forget($table);

            return self::hasColumn($table, 'quantity');
        } catch (Throwable $e) {
            report($e);

            return false;
        }
    }

    /**
     * Ensure sourcing_requests has weight, total_packages, and dimensions columns.
     */
    public static function ensureSourcingRequestsColumns(): void
    {
        $table = 'sourcing_requests';
        $needed = ['weight', 'total_packages', 'dimensions'];
        $missing = array_filter($needed, fn (string $col) => ! self::hasColumn($table, $col));

        if ($missing === [] || ! empty(self::$ensured[$table])) {
            return;
        }
        self::$ensured[$table] = true;

        try {
            Schema::table($table, function (Blueprint $blueprint) use ($table): void {
                if (! Schema::hasColumn($table, 'weight')) {
                    $blueprint->decimal('weight', 10, 2)->nullable();
                }
                if (! Schema::hasColumn($table, 'total_packages')) {
                    $blueprint->unsignedInteger('total_packages')->default(1);
                }
                if (! Schema::hasColumn($table, 'dimensions')) {
                    $blueprint->string('dimensions', 100)->nullable();
                }
            });
            self::forget($table);
        } catch (Throwable $e) {
            report($e);
        }
    }
}
