<?php

namespace Database\Seeders\Content;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Seed the services currently shown on the website.
     */
    public function run(): void
    {
        foreach ($this->rows() as $index => $row) {
            Service::query()->updateOrCreate(['title' => $row['title']], $row + ['sort_order' => $index + 1, 'visible' => true]);
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function rows(): array
    {
        return [
            [
                'title' => 'Laravel Development',
                'icon' => '</>',
                'description' => 'Custom websites and web apps built on Laravel MVC and MySQL — clean, secure and easy to extend.',
                'features' => ['Custom Laravel websites & web apps', 'MVC architecture with MySQL', 'Admin panels & dashboards', 'Production deployment'],
            ],
            [
                'title' => 'WordPress & WooCommerce',
                'icon' => 'Wp',
                'description' => 'Theme and plugin customization, Elementor builds and online stores that are easy for you to manage.',
                'features' => ['Theme & plugin customization', 'Elementor page building', 'WooCommerce stores', 'Speed & usability tuning'],
            ],
            [
                'title' => 'API Integration',
                'icon' => '{ }',
                'description' => 'Country, airline and other third-party APIs wired in reliably so external data shows up cleanly.',
                'features' => ['Country & airline APIs', 'Third-party REST integrations', 'Data processing & display', 'Graceful error handling'],
            ],
            [
                'title' => 'Payment Gateways',
                'icon' => '$',
                'description' => 'Secure online payment workflows with the gateways your customers use — tested from checkout to confirmation.',
                'features' => ['SSLCommerz', 'Stripe & PayPal', 'bKash', 'End-to-end payment testing'],
            ],
            [
                'title' => 'Responsive Frontend',
                'icon' => '▭',
                'description' => 'Fast, mobile-first interfaces with HTML5, CSS3, Tailwind, Bootstrap, Sass and jQuery.',
                'features' => ['Pixel-careful UI development', 'Mobile-first layouts', 'Accessible, semantic markup', 'Cross-browser testing'],
            ],
            [
                'title' => 'Hosting & Deployment',
                'icon' => '↑',
                'description' => 'Domain, hosting, cPanel and database setup, then a careful launch with testing and handover.',
                'features' => ['Hosting & domain configuration', 'cPanel & database setup', 'Launch checks & troubleshooting', 'Post-launch support'],
            ],
        ];
    }
}
