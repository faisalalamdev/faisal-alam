<?php

namespace App\Services\Analytics;

use Illuminate\Http\Request;

/**
 * Works out browser, operating system, device type, country and referrer from a request,
 * without third-party packages and without storing the visitor's IP address.
 */
class VisitorDetector
{
    private const BOT_PATTERN = '/bot|crawl|spider|slurp|mediapartners|facebookexternalhit|embedly|quora link|whatsapp|telegram|discord|preview|monitor|uptime|pingdom|lighthouse|pagespeed|headless|phantom|python|curl|wget|httpclient|guzzle|axios|node-fetch|java\/|go-http|okhttp|postman|insomnia|scrapy/i';

    public function isBot(Request $request): bool
    {
        $agent = (string) $request->userAgent();

        return $agent === '' || preg_match(self::BOT_PATTERN, $agent) === 1;
    }

    public function browser(string $agent): string
    {
        return match (true) {
            (bool) preg_match('/Edg(e|A|iOS)?\//', $agent) => 'Edge',
            (bool) preg_match('/OPR\/|Opera/', $agent) => 'Opera',
            (bool) preg_match('/SamsungBrowser/', $agent) => 'Samsung Internet',
            (bool) preg_match('/UCBrowser/', $agent) => 'UC Browser',
            (bool) preg_match('/Firefox|FxiOS/', $agent) => 'Firefox',
            (bool) preg_match('/Chrome|CriOS/', $agent) => 'Chrome',
            (bool) preg_match('/Safari/', $agent) => 'Safari',
            (bool) preg_match('/MSIE|Trident/', $agent) => 'Internet Explorer',
            default => 'Unknown',
        };
    }

    public function os(string $agent): string
    {
        if (preg_match('/Windows NT ([\d.]+)/', $agent, $m)) {
            return match ($m[1]) {
                '10.0' => 'Windows 10',
                '6.3' => 'Windows 8.1',
                '6.2' => 'Windows 8',
                '6.1' => 'Windows 7',
                default => 'Windows',
            };
        }

        return match (true) {
            (bool) preg_match('/iPhone|iPad|iPod/', $agent) => 'iOS',
            (bool) preg_match('/Android/', $agent) => 'Android',
            (bool) preg_match('/CrOS/', $agent) => 'Chrome OS',
            (bool) preg_match('/Mac OS X|Macintosh/', $agent) => 'Mac OS X',
            (bool) preg_match('/Linux/', $agent) => 'Linux',
            default => 'Unknown',
        };
    }

    public function device(string $agent): string
    {
        return match (true) {
            (bool) preg_match('/iPad|Tablet|PlayBook|Silk|(Android(?!.*Mobile))/i', $agent) => 'Tablet',
            (bool) preg_match('/Mobile|iPhone|iPod|Android|BlackBerry|IEMobile|Opera Mini/i', $agent) => 'Mobile',
            default => 'Desktop',
        };
    }

    /**
     * Two-letter country code from CDN/proxy headers, falling back to the browser language region.
     */
    public function country(Request $request): ?string
    {
        foreach (['CF-IPCountry', 'CloudFront-Viewer-Country', 'X-Country-Code', 'X-Vercel-IP-Country', 'X-AppEngine-Country', 'GeoIP-Country-Code'] as $header) {
            $code = strtoupper(trim((string) $request->header($header)));
            if (preg_match('/^[A-Z]{2}$/', $code) && ! in_array($code, ['XX', 'T1', 'ZZ'], true)) {
                return $code;
            }
        }

        if (preg_match('/^[a-z]{2,3}[-_]([A-Za-z]{2})\b/', (string) $request->header('Accept-Language'), $m)) {
            return strtoupper($m[1]);
        }

        return null;
    }

    /**
     * Host of an external referrer, or null for direct and internal traffic.
     */
    public function referrer(Request $request): ?string
    {
        $host = parse_url((string) $request->headers->get('referer'), PHP_URL_HOST);

        if (! is_string($host) || $host === '') {
            return null;
        }

        $host = strtolower($host);

        return $host === strtolower($request->getHost()) ? null : substr($host, 0, 190);
    }

    /**
     * Flag emoji for a country code.
     */
    public static function flag(?string $code): string
    {
        if (! $code || ! preg_match('/^[A-Z]{2}$/', $code)) {
            return '🌐';
        }

        return mb_chr(0x1F1E6 + ord($code[0]) - 65).mb_chr(0x1F1E6 + ord($code[1]) - 65);
    }

    /**
     * English country name for a code.
     */
    public static function countryName(?string $code): string
    {
        if (! $code) {
            return 'Unknown';
        }

        if (class_exists(\Locale::class)) {
            $name = \Locale::getDisplayRegion('und_'.$code, 'en');
            if ($name && $name !== $code) {
                return $name;
            }
        }

        return $code;
    }
}
