<?php

namespace App\View\Composers;

use App\Models\Setting;
use Illuminate\View\View;

/**
 * Shares the site settings ($site) with every public view.
 */
class SiteComposer
{
    public function compose(View $view): void
    {
        $site = Setting::allValues();

        $logoLight = $site['logoLight'] ?: 'assets/frontend/images/logo-wordmark.png';
        $logoDark = $site['logoDark'] ?: 'assets/frontend/images/logo-wordmark-light.png';
        $site['logoLightUrl'] = asset($logoLight);
        $site['logoDarkUrl'] = asset($logoDark);
        // Width/height attributes stop the header from shifting while the logo loads (CLS).
        $site['logoLightSize'] = self::imageSize($logoLight);
        $site['logoDarkSize'] = self::imageSize($logoDark);
        $site['faviconUrl'] = $site['favicon'] ? asset($site['favicon']) : null;
        $site['resumeUrl'] = asset($site['resumePath']);
        $site['whatsappUrl'] = $site['whatsapp'] ? 'https://wa.me/'.preg_replace('/\D+/', '', $site['whatsapp']) : null;
        $site['phoneHref'] = $site['phone'] ? 'tel:'.preg_replace('/[^\d+]/', '', $site['phone']) : null;

        $view->with('site', $site);
    }

    /**
     * width="…" height="…" attributes for a local image, or '' when unknown.
     */
    private static function imageSize(string $path): string
    {
        static $sizes = [];

        if (! array_key_exists($path, $sizes)) {
            $file = public_path(ltrim($path, '/'));
            $info = ! str_contains($path, '://') && is_file($file) ? @getimagesize($file) : false;
            $sizes[$path] = $info ? sprintf('width="%d" height="%d"', $info[0], $info[1]) : '';
        }

        return $sizes[$path];
    }
}
