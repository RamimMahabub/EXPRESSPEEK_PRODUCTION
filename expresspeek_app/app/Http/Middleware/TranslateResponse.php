<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class TranslateResponse
{
    /**
     * Cached translation dictionary loaded from lang/bn.json.
     *
     * @var array<string, string>|null
     */
    private static ?array $dictionary = null;

    /**
     * Case-insensitive lookup map.
     *
     * @var array<string, string>|null
     */
    private static ?array $lowerDictionary = null;

    /**
     * Last modified timestamp of lang/bn.json to prevent stale in-memory cache.
     */
    private static ?int $dictionaryMtime = null;

    /**
     * Route names that should remain in English (international shipping labels, waybills, customs invoices).
     */
    private const SKIP_ROUTE_PATTERNS = [
        '*.waybill',
        '*.invoice',
        '*.invoice.*',
        '*.label',
        '*.label.*',
        '*invoice-pdf*',
        '*label-print*',
    ];

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (App::getLocale() !== 'bn') {
            return $response;
        }

        if ($this->shouldSkip($request, $response)) {
            return $response;
        }

        $content = $response->getContent();
        if (! is_string($content) || $content === '') {
            return $response;
        }

        $dictionary = $this->loadDictionary();
        if ($dictionary === []) {
            return $response;
        }

        $translated = $this->translateHtml($content, $dictionary);
        $translated = $this->injectClientTranslator($translated);
        $response->setContent($translated);

        return $response;
    }

    private function shouldSkip(Request $request, Response $response): bool
    {
        if ($request->expectsJson() || $request->is('api/*') || $request->is('locale/*')) {
            return true;
        }

        $contentType = (string) $response->headers->get('Content-Type', '');
        if ($contentType !== '' && ! str_contains(strtolower($contentType), 'text/html')) {
            return true;
        }

        if ($response->isRedirection() || $response->getStatusCode() >= 500) {
            return true;
        }

        $routeName = $request->route()?->getName();
        if ($routeName) {
            foreach (self::SKIP_ROUTE_PATTERNS as $pattern) {
                if (Str::is($pattern, $routeName)) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * @return array<string, string>
     */
    private function loadDictionary(): array
    {
        $path = base_path('lang/bn.json');
        if (! is_file($path)) {
            self::$lowerDictionary = [];
            self::$dictionaryMtime = null;

            return self::$dictionary = [];
        }

        $mtime = (int) filemtime($path);
        if (self::$dictionary !== null && self::$dictionaryMtime === $mtime) {
            return self::$dictionary;
        }

        $decoded = json_decode((string) file_get_contents($path), true);
        if (! is_array($decoded)) {
            self::$lowerDictionary = [];
            self::$dictionaryMtime = null;

            return self::$dictionary = [];
        }

        $normalized = [];
        $lower = [];
        foreach ($decoded as $key => $value) {
            if (! is_string($key) || ! is_string($value)) {
                continue;
            }
            $normKey = trim((string) preg_replace('/\s+/', ' ', $key));
            if ($normKey === '') {
                continue;
            }
            $normalized[$normKey] = $value;
            $lower[mb_strtolower($normKey, 'UTF-8')] = $value;
        }

        self::$dictionary = $normalized;
        self::$lowerDictionary = $lower;
        self::$dictionaryMtime = $mtime;

        return self::$dictionary;
    }

    /**
     * Inject client-side MutationObserver translator for Alpine.js / JS dynamic text.
     */
    private function injectClientTranslator(string $html): string
    {
        if (str_contains($html, '/locale/bn-dict.js')) {
            return $html;
        }

        $path = base_path('lang/bn.json');
        $ver = is_file($path) ? (string) filemtime($path) : '1';
        $tag = '<script defer src="' . url('/locale/bn-dict.js') . '?v=' . $ver . '"></script>';

        if (stripos($html, '</body>') !== false) {
            return (string) preg_replace('/<\/body>/i', $tag . "\n</body>", $html, 1);
        }

        return $html;
    }

    /**
     * Safely translate visible text nodes and selected attributes without touching
     * script/style/textarea/code/pre/svg blocks or Alpine/HTML attributes.
     *
     * @param  array<string, string>  $dictionary
     */
    private function translateHtml(string $html, array $dictionary): string
    {
        $pattern = '/(<!--.*?-->|<(script|style|textarea|code|pre|svg)\b[^>]*>.*?<\/\2\s*>|<[^>]+>)/is';
        $tokens = preg_split($pattern, $html, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);

        if ($tokens === false) {
            return $html;
        }

        $result = '';
        $skipDepth = 0;

        foreach ($tokens as $index => $token) {
            if (in_array(strtolower($token), ['script', 'style', 'textarea', 'code', 'pre', 'svg'], true)) {
                $prev = $tokens[$index - 1] ?? '';
                if ($prev !== '' && preg_match('/^<' . preg_quote($token, '/') . '\b/i', $prev)) {
                    continue;
                }
            }

            if (str_starts_with($token, '<!--') || preg_match('/^<(script|style|textarea|code|pre|svg)\b/i', $token)) {
                $result .= $token;
                continue;
            }

            if (str_starts_with($token, '<') && str_ends_with($token, '>')) {
                if (str_contains($token, 'data-no-translate')) {
                    $skipDepth++;
                    $result .= $token;
                    continue;
                }

                if ($skipDepth > 0) {
                    if (preg_match('/^<\/[a-zA-Z0-9-]+\s*>$/', $token)) {
                        $skipDepth = max(0, $skipDepth - 1);
                    } elseif (! str_ends_with($token, '/>') && ! preg_match('/^<(area|base|br|col|embed|hr|img|input|link|meta|param|source|track|wbr)\b/i', $token)) {
                        $skipDepth++;
                    }
                    $result .= $token;
                    continue;
                }

                $result .= $this->translateTagAttributes($token, $dictionary);
                continue;
            }

            if ($skipDepth > 0) {
                $result .= $token;
                continue;
            }

            $result .= $this->translateTextNode($token, $dictionary);
        }

        return $result;
    }

    /**
     * Translate placeholder, title, aria-label, and submit button value attributes inside an HTML tag.
     *
     * @param  array<string, string>  $dictionary
     */
    private function translateTagAttributes(string $tag, array $dictionary): string
    {
        if (preg_match('/\b(?:placeholder|title|aria-label)=/i', $tag)) {
            $tag = (string) preg_replace_callback(
                '/(\b(?:placeholder|title|aria-label)=")([^"]+)(")/i',
                function (array $m) use ($dictionary): string {
                    $raw = html_entity_decode($m[2], ENT_QUOTES | ENT_HTML5, 'UTF-8');
                    $normalized = trim((string) preg_replace('/\s+/', ' ', $raw));
                    $translated = $this->lookup($normalized, $dictionary);

                    if ($translated === null) {
                        return $m[0];
                    }

                    return $m[1] . htmlspecialchars($translated, ENT_QUOTES | ENT_HTML5, 'UTF-8') . $m[3];
                },
                $tag
            );
        }

        if (preg_match('/^<input\b/i', $tag) && preg_match('/\btype="(?:submit|button)"/i', $tag) && preg_match('/\bvalue="/i', $tag)) {
            $tag = (string) preg_replace_callback(
                '/(\bvalue=")([^"]+)(")/i',
                function (array $m) use ($dictionary): string {
                    $raw = html_entity_decode($m[2], ENT_QUOTES | ENT_HTML5, 'UTF-8');
                    $normalized = trim((string) preg_replace('/\s+/', ' ', $raw));
                    $translated = $this->lookup($normalized, $dictionary);

                    if ($translated === null) {
                        return $m[0];
                    }

                    return $m[1] . htmlspecialchars($translated, ENT_QUOTES | ENT_HTML5, 'UTF-8') . $m[3];
                },
                $tag
            );
        }

        return $tag;
    }

    /**
     * Translate a visible text node while preserving leading/trailing whitespace.
     *
     * @param  array<string, string>  $dictionary
     */
    private function translateTextNode(string $text, array $dictionary): string
    {
        if (trim($text) === '' || ! preg_match('/[A-Za-z]/', $text)) {
            return $text;
        }

        if (! preg_match('/^(\s*)(.*?)(\s*)$/s', $text, $m)) {
            return $text;
        }

        $leading = $m[1];
        $core = $m[2];
        $trailing = $m[3];

        $decoded = html_entity_decode($core, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $normalized = trim((string) preg_replace('/\s+/', ' ', $decoded));

        $translated = $this->lookup($normalized, $dictionary);
        if ($translated === null) {
            return $text;
        }

        return $leading . htmlspecialchars($translated, ENT_QUOTES | ENT_HTML5, 'UTF-8') . $trailing;
    }

    /**
     * Look up a normalized string in the dictionary (exact, case-insensitive, punctuation-trimmed, or dynamic pattern).
     *
     * @param  array<string, string>  $dictionary
     */
    private function lookup(string $text, array $dictionary): ?string
    {
        if (isset($dictionary[$text])) {
            return $dictionary[$text];
        }

        $lower = mb_strtolower($text, 'UTF-8');
        if (isset(self::$lowerDictionary[$lower])) {
            return self::$lowerDictionary[$lower];
        }

        // Handle trailing punctuation (: * ... → -> . ! ?)
        if (preg_match('/^(.*?)([:*!.?]|\.\.\.|→|->)$/u', $text, $m)) {
            $base = trim($m[1]);
            $suffix = $m[2];
            $baseLower = mb_strtolower($base, 'UTF-8');
            $hit = $dictionary[$base] ?? (self::$lowerDictionary[$baseLower] ?? null);
            if ($hit !== null) {
                if ($suffix === '->') {
                    return $hit . ' →';
                }
                if ($suffix === '.') {
                    return str_ends_with($hit, '।') ? $hit : $hit . '।';
                }

                return $hit . $suffix;
            }
        }

        // Dynamic patterns
        if (preg_match('/^©\s*(\d{4})\s+(Express\s*Peek(?:\s+Logistics)?)\.?\s*All rights reserved\.?$/i', $text, $m)) {
            return "© {$m[1]} {$m[2]}। সর্বস্বত্ব সংরক্ষিত।";
        }

        if (preg_match('/^Welcome back,\s*(.+?)(\.?)$/i', $text, $m)) {
            return "স্বাগতম, {$m[1]}{$m[2]}";
        }

        if (preg_match('/^Ship from\s+(Dhaka|Sylhet|Chittagong|Chattogram)$/i', $text, $m)) {
            $cities = [
                'dhaka' => 'ঢাকা',
                'sylhet' => 'সিলেট',
                'chittagong' => 'চট্টগ্রাম',
                'chattogram' => 'চট্টগ্রাম',
            ];
            $cityBn = $cities[strtolower($m[1])] ?? $m[1];

            return "{$cityBn} থেকে পাঠান";
        }

        if (preg_match('/^Call\s+(\+?[0-9\s-]+)$/i', $text, $m)) {
            return "কল করুন {$m[1]}";
        }

        if (preg_match('/^Shipment\s+((?=[A-Z0-9-]*\d)[A-Z0-9-]+)$/i', $text, $m)) {
            return "শিপমেন্ট {$m[1]}";
        }

        if (preg_match('/^Last updated:?\s+(.+)$/i', $text, $m)) {
            return 'সর্বশেষ আপডেট: ' . $this->translateRelativeTime($m[1]);
        }

        if (preg_match('/^(\d+)\s+(piece|pieces)$/i', $text, $m)) {
            return "{$m[1]}টি পিস";
        }

        if (preg_match('/^Step\s+(\d+)$/i', $text, $m)) {
            return "ধাপ {$m[1]}";
        }

        if (preg_match('/^Package\s+(\d+)$/i', $text, $m)) {
            return "প্যাকেজ {$m[1]}";
        }

        if (preg_match('/^(\d+)\s+Carriers$/i', $text, $m)) {
            return "{$m[1]}টি ক্যারিয়ার";
        }

        if (preg_match('/^(\d+\+?)\s+Countries$/i', $text, $m)) {
            return "{$m[1]} দেশ";
        }

        if (preg_match('/^ETA\s+(.+)$/i', $text, $m)) {
            return "সম্ভাব্য ডেলিভারি {$m[1]}";
        }

        if (preg_match('/^Destination:\s*(.+)$/i', $text, $m)) {
            return "গন্তব্য: {$m[1]}";
        }

        return null;
    }

    private function translateRelativeTime(string $time): string
    {
        $t = trim($time);
        if (strcasecmp($t, 'recently') === 0) {
            return 'সম্প্রতি';
        }
        $replacements = [
            'seconds ago' => 'সেকেন্ড আগে',
            'second ago' => 'সেকেন্ড আগে',
            'minutes ago' => 'মিনিট আগে',
            'minute ago' => 'মিনিট আগে',
            'hours ago' => 'ঘণ্টা আগে',
            'hour ago' => 'ঘণ্টা আগে',
            'days ago' => 'দিন আগে',
            'day ago' => 'দিন আগে',
            'weeks ago' => 'সপ্তাহ আগে',
            'week ago' => 'সপ্তাহ আগে',
            'months ago' => 'মাস আগে',
            'month ago' => 'মাস আগে',
            'years ago' => 'বছর আগে',
            'year ago' => 'বছর আগে',
        ];

        return str_ireplace(array_keys($replacements), array_values($replacements), $t);
    }
}
