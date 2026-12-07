<?php

namespace App\View\Composers;

use App\Http\Controllers\Admin\SettingController;
use App\Models\Message;
use Illuminate\View\View;

/**
 * Data needed by the admin layout and auth pages: the signed-in admin, settings and unread count.
 */
class AdminComposer
{
    public function compose(View $view): void
    {
        $admin = auth('admin')->user();
        $settings = SettingController::publicSettings();

        $view->with([
            'adminUser' => $admin,
            'adminSettings' => $settings,
            'adminLogoLight' => $settings['logoLight'] ?: asset('assets/backend/images/logo-light.png'),
            'adminLogoDark' => $settings['logoDark'] ?: asset('assets/backend/images/logo-dark.png'),
            'adminFavicon' => $settings['favicon'] ?: null,
            'unreadCount' => $admin ? Message::query()->unread()->count() : 0,
        ]);
    }
}
