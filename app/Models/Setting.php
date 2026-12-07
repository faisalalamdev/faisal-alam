<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Throwable;

#[Fillable(['key', 'value'])]
class Setting extends Model
{
    private const CACHE_KEY = 'site_settings';

    /**
     * Values already resolved during this request.
     *
     * @var array<string, mixed>|null
     */
    private static ?array $resolved = null;

    /**
     * Keys stored as true/false.
     */
    public const BOOLEANS = ['available', 'maintenance'];

    /**
     * Default values used until a setting is saved from the admin panel.
     *
     * @var array<string, mixed>
     */
    public const DEFAULTS = [
        // General
        'siteTitle' => 'Faisal Alam — Full Stack Web Developer',
        'tagline' => 'Laravel & WordPress Developer',
        'email' => 'faisal.alam.dev@gmail.com',
        'phone' => '+880 1624 823163',
        'whatsapp' => '8801624823163',
        'location' => 'Dhaka, Bangladesh',
        'resumeName' => 'Faisal_Alam_Resume.pdf',
        'resumePath' => 'assets/frontend/Faisal_Alam_Resume.pdf',
        // Branding (empty = built-in default files)
        'logoLight' => '',
        'logoDark' => '',
        'favicon' => '',
        // Homepage
        'heroTitle' => 'Full Stack Web Developer building fast Laravel & WordPress websites.',
        'heroText' => "Hi, I'm Faisal Alam from Dhaka, Bangladesh. With 4+ years of experience and 38+ live websites, I handle everything from development and API or payment integration to hosting and deployment.",
        'available' => true,
        'statYears' => '4+',
        'statSites' => '38+',
        'statGateways' => '4',
        'statIndustries' => '5+',
        // Social
        'github' => 'https://github.com/faisalalamdev',
        'linkedin' => 'https://linkedin.com/in/faisalalamdev',
        'website' => 'https://faisalalamdev.com',
        'facebook' => '',
        'twitter' => '',
        // SEO
        'metaDescription' => 'Faisal Alam is a Full Stack Web Developer in Dhaka, Bangladesh with 4+ years of experience building Laravel and WordPress websites.',
        'metaKeywords' => 'Laravel developer, WordPress developer, full stack developer, Dhaka',
        // System
        'defaultTheme' => 'light',
        'maintenance' => false,
        'maintenanceEta' => '',
    ];

    /**
     * All settings merged over the defaults (cached).
     *
     * @return array<string, mixed>
     */
    public static function allValues(): array
    {
        if (static::$resolved !== null) {
            return static::$resolved;
        }

        try {
            $stored = Cache::rememberForever(self::CACHE_KEY, fn () => static::query()->pluck('value', 'key')->all());
        } catch (Throwable) {
            $stored = [];
        }

        $values = array_merge(self::DEFAULTS, array_intersect_key($stored, self::DEFAULTS));

        foreach (self::BOOLEANS as $key) {
            $values[$key] = filter_var($values[$key], FILTER_VALIDATE_BOOLEAN);
        }

        return static::$resolved = $values;
    }

    /**
     * A single setting value.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        return static::allValues()[$key] ?? $default;
    }

    /**
     * Save several settings at once.
     *
     * @param  array<string, mixed>  $values
     */
    public static function putMany(array $values): void
    {
        foreach (array_intersect_key($values, self::DEFAULTS) as $key => $value) {
            if (in_array($key, self::BOOLEANS, true)) {
                $value = $value ? '1' : '0';
            }

            static::query()->updateOrCreate(['key' => $key], ['value' => $value ?? '']);
        }

        static::flush();
    }

    /**
     * Forget the cached settings so the next read comes from the database.
     */
    public static function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
        static::$resolved = null;
    }
}
