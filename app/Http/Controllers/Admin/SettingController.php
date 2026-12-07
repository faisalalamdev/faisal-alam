<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\MediaUploader;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class SettingController extends Controller
{
    /**
     * Brand images that can be uploaded or reset.
     *
     * @var array<string, array{folder: string, max: int}>
     */
    private const BRANDING = [
        'logoLight' => ['folder' => 'branding', 'max' => 1536 * 1024],
        'logoDark' => ['folder' => 'branding', 'max' => 1536 * 1024],
        'favicon' => ['folder' => 'branding', 'max' => 512 * 1024],
    ];

    public function __construct(private readonly MediaUploader $uploader)
    {
    }

    /**
     * Site settings tabs.
     */
    public function index(): View
    {
        return view('admin.modules.settings.settings');
    }

    /**
     * Save one settings tab.
     */
    public function update(Request $request, string $group): JsonResponse
    {
        $rules = $this->rules($group);
        abort_if($rules === null, 404);

        $data = $request->validate($rules['rules'], $rules['messages'] ?? []);

        foreach ($rules['booleans'] ?? [] as $key) {
            $data[$key] = $request->boolean($key);
        }

        Setting::putMany($data);

        return response()->json(['message' => $rules['saved'], 'settings' => $this->publicSettings()]);
    }

    /**
     * Upload a logo or favicon.
     */
    public function uploadBrand(Request $request, string $key): JsonResponse
    {
        abort_unless(isset(self::BRANDING[$key]), 404);

        $request->validate(['image' => ['required', 'string']]);

        $types = $key === 'favicon' ? MediaUploader::ICON_TYPES : MediaUploader::IMAGE_TYPES;
        $path = $this->uploader->image($request->input('image'), Setting::get($key), self::BRANDING[$key]['folder'], 'image', self::BRANDING[$key]['max'], $types);

        Setting::putMany([$key => $path]);

        return response()->json([
            'message' => $key === 'favicon' ? 'Favicon updated' : 'Logo updated',
            'url' => asset($path),
            'settings' => $this->publicSettings(),
        ]);
    }

    /**
     * Remove a custom logo or favicon and go back to the default file.
     */
    public function resetBrand(string $key): JsonResponse
    {
        abort_unless(isset(self::BRANDING[$key]), 404);

        $this->uploader->delete(Setting::get($key));
        Setting::putMany([$key => '']);

        return response()->json([
            'message' => $key === 'favicon' ? 'Favicon reset' : 'Logo reset to default',
            'settings' => $this->publicSettings(),
        ]);
    }

    /**
     * Replace the downloadable resume PDF.
     */
    public function uploadResume(Request $request): JsonResponse
    {
        $request->validate([
            'resume' => ['required', 'file', 'mimes:pdf', 'mimetypes:application/pdf', 'max:3072'],
        ], [
            'resume.mimes' => 'Please choose a PDF file.',
            'resume.mimetypes' => 'Please choose a PDF file.',
            'resume.max' => 'File too large. Max 3 MB.',
        ]);

        $file = $request->file('resume');
        $original = preg_replace('/[^A-Za-z0-9._ -]/', '', $file->getClientOriginalName()) ?: 'resume.pdf';

        $old = Setting::get('resumePath');
        $path = $this->uploader->file($file, 'resume', uniqid().'-'.str_replace(' ', '_', $original));
        $this->uploader->delete($old);

        Setting::putMany(['resumePath' => $path, 'resumeName' => $original]);

        return response()->json(['message' => 'Resume uploaded', 'settings' => $this->publicSettings()]);
    }

    /**
     * Clear the application caches (replaces the demo "reset" button).
     */
    public function clearCache(): JsonResponse
    {
        try {
            Artisan::call('optimize:clear');
        } catch (Throwable $e) {
            report($e);

            return response()->json(['message' => 'Could not clear the cache: '.$e->getMessage()], 500);
        }

        return response()->json(['message' => 'Cache cleared']);
    }

    /**
     * Settings as sent to the admin scripts (image paths become full URLs).
     *
     * @return array<string, mixed>
     */
    public static function publicSettings(): array
    {
        $settings = Setting::allValues();

        foreach (['logoLight', 'logoDark', 'favicon'] as $key) {
            $settings[$key] = $settings[$key] ? asset($settings[$key]) : '';
        }

        $settings['resumeUrl'] = asset($settings['resumePath']);

        return $settings;
    }

    /**
     * Validation rules per settings tab.
     *
     * @return array<string, mixed>|null
     */
    private function rules(string $group): ?array
    {
        $optionalUrl = ['nullable', 'url:http,https', 'max:500'];

        return match ($group) {
            'general' => [
                'rules' => [
                    'siteTitle' => ['required', 'string', 'max:150'],
                    'tagline' => ['nullable', 'string', 'max:150'],
                    'email' => ['required', 'email', 'max:255'],
                    'phone' => ['nullable', 'string', 'max:50'],
                    'whatsapp' => ['nullable', 'regex:/^[0-9]{6,20}$/'],
                    'location' => ['nullable', 'string', 'max:150'],
                ],
                'messages' => ['whatsapp.regex' => 'Use digits only, including the country code.'],
                'saved' => 'General settings saved',
            ],
            'homepage' => [
                'rules' => [
                    'heroTitle' => ['required', 'string', 'max:300'],
                    'heroText' => ['nullable', 'string', 'max:1000'],
                    'available' => ['boolean'],
                    'statYears' => ['nullable', 'string', 'max:20'],
                    'statSites' => ['nullable', 'string', 'max:20'],
                    'statGateways' => ['nullable', 'string', 'max:20'],
                    'statIndustries' => ['nullable', 'string', 'max:20'],
                ],
                'booleans' => ['available'],
                'saved' => 'Homepage content saved',
            ],
            'social' => [
                'rules' => [
                    'github' => $optionalUrl,
                    'linkedin' => $optionalUrl,
                    'website' => $optionalUrl,
                    'facebook' => $optionalUrl,
                    'twitter' => $optionalUrl,
                ],
                'messages' => ['*.url' => 'Enter a valid URL (https://…).'],
                'saved' => 'Social links saved',
            ],
            'seo' => [
                'rules' => [
                    'metaDescription' => ['nullable', 'string', 'max:160'],
                    'metaKeywords' => ['nullable', 'string', 'max:255'],
                ],
                'messages' => ['metaDescription.max' => 'Keep the description under 160 characters.'],
                'saved' => 'SEO settings saved',
            ],
            'system' => [
                'rules' => [
                    'defaultTheme' => ['required', Rule::in(['dark', 'light'])],
                    'maintenance' => ['boolean'],
                    'maintenanceEta' => ['nullable', 'date'],
                ],
                'booleans' => ['maintenance'],
                'saved' => 'System settings saved',
            ],
            default => null,
        };
    }
}
