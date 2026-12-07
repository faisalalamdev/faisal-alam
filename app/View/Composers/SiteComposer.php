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

        $site['logoLightUrl'] = asset($site['logoLight'] ?: 'assets/frontend/images/logo-wordmark.png');
        $site['logoDarkUrl'] = asset($site['logoDark'] ?: 'assets/frontend/images/logo-wordmark-light.png');
        $site['faviconUrl'] = $site['favicon'] ? asset($site['favicon']) : null;
        $site['resumeUrl'] = asset($site['resumePath']);
        $site['whatsappUrl'] = $site['whatsapp'] ? 'https://wa.me/'.preg_replace('/\D+/', '', $site['whatsapp']) : null;
        $site['phoneHref'] = $site['phone'] ? 'tel:'.preg_replace('/[^\d+]/', '', $site['phone']) : null;

        $view->with('site', $site);
    }
}
