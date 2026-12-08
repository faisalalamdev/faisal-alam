<?php

namespace Database\Seeders\Content;

use App\Models\PricingPlan;
use Illuminate\Database\Seeder;

/**
 * Starting packages, priced in BDT.
 *
 * Set against Bangladesh market rates checked in December 2026: agencies list a 5-page WordPress
 * site from about ৳15,000, WooCommerce stores from about ৳25,000, custom CMS builds from about
 * ৳35,000 and custom Laravel e-commerce from about ৳1,20,000; basic e-commerce sites are commonly
 * quoted at ৳25,000–60,000 and standard ones at ৳60,000–2,00,000. These packages sit slightly
 * below those agency rates.
 */
class PricingPlanSeeder extends Seeder
{
    /**
     * Seed (or refresh) the packages.
     */
    public function run(): void
    {
        foreach ($this->rows() as $row) {
            PricingPlan::query()->updateOrCreate(['slug' => $row['slug']], $row);
        }
    }

    /**
     * Add packages that do not exist yet, without overwriting edits made in the admin panel.
     */
    public function insertMissing(): void
    {
        foreach ($this->rows() as $row) {
            PricingPlan::query()->firstOrCreate(['slug' => $row['slug']], $row);
        }
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function rows(): array
    {
        return [
            [
                'category' => 'Laravel',
                'type' => 'portfolio',
                'name' => 'Laravel Portfolio Website',
                'slug' => 'laravel-portfolio-website',
                'tagline' => 'A custom-coded personal or business site with its own admin panel.',
                'description' => 'Built from scratch on Laravel instead of a theme, so it stays fast, secure and easy to extend. You manage projects, services, blog posts and messages from a private dashboard — no plugins to keep updating.',
                'price' => 28000,
                'price_note' => 'One-time · starting price',
                'delivery_time' => '15–20 working days',
                'support_period' => '60 days free support',
                'features' => [
                    'Custom responsive design (up to 7 pages)',
                    'Admin panel for projects, services & blog',
                    'Contact form with inbox and spam protection',
                    'SEO meta tags, XML sitemap & schema markup',
                    'Automatic WebP image optimisation',
                    'Light / dark theme and fast page loads',
                    'Secure admin login with rate limiting',
                ],
                'deliverables' => [
                    'Live website deployed on your cPanel or VPS hosting',
                    'Full source code in a private Git repository',
                    'Admin account and a short handover walkthrough',
                    'Setup notes for hosting, backups and updates',
                ],
                'is_featured' => false,
                'visible' => true,
                'sort_order' => 1,
            ],
            [
                'category' => 'Laravel',
                'type' => 'ecommerce',
                'name' => 'Laravel E-commerce Website',
                'slug' => 'laravel-ecommerce-website',
                'tagline' => 'A custom online store built around how your business sells.',
                'description' => 'For shops that have outgrown ready-made plugins: custom checkout rules, stock control and order workflows, with local payment gateways verified on the server so every order marked paid really is paid.',
                'price' => 65000,
                'price_note' => 'One-time · starting price',
                'delivery_time' => '30–45 working days',
                'support_period' => '90 days free support',
                'features' => [
                    'Product catalogue with categories, variants & stock',
                    'Cart, checkout and customer accounts',
                    'SSLCommerz or bKash payment + Cash on Delivery',
                    'Server-side payment validation and IPN handling',
                    'Delivery charges by zone (inside / outside Dhaka)',
                    'Order, customer, coupon and stock management',
                    'Order emails, invoices and sales reports',
                    'Role-based admin access',
                ],
                'deliverables' => [
                    'Live store deployed with SSL on your hosting',
                    'Full source code in a private Git repository',
                    'Admin dashboard with staff accounts',
                    'Payment workflow tested end to end before launch',
                    'Handover walkthrough and written documentation',
                ],
                'is_featured' => true,
                'visible' => true,
                'sort_order' => 2,
            ],
            [
                'category' => 'WordPress',
                'type' => 'portfolio',
                'name' => 'WordPress Portfolio Website',
                'slug' => 'wordpress-portfolio-website',
                'tagline' => 'A professional site you can update yourself, launched quickly.',
                'description' => 'Ideal for freelancers, consultants and small businesses that need a polished presence fast and want to edit pages, posts and images without touching code.',
                'price' => 12000,
                'price_note' => 'One-time · starting price',
                'delivery_time' => '7–10 working days',
                'support_period' => '30 days free support',
                'features' => [
                    'Responsive theme set up and customised (up to 6 pages)',
                    'Easy page editing with the block editor or Elementor',
                    'Contact form with email notifications',
                    'On-page SEO setup (Yoast or Rank Math)',
                    'Caching and image compression for speed',
                    'Security hardening and SSL setup',
                    'Google Analytics & Search Console connected',
                ],
                'deliverables' => [
                    'Live website on your domain and hosting',
                    'WordPress admin account',
                    'Full site backup at handover',
                    'Short walkthrough on editing pages and posts',
                ],
                'is_featured' => false,
                'visible' => true,
                'sort_order' => 3,
            ],
            [
                'category' => 'WordPress',
                'type' => 'ecommerce',
                'name' => 'WordPress E-commerce Website',
                'slug' => 'wordpress-ecommerce-website',
                'tagline' => 'A WooCommerce store ready to take orders in Bangladesh.',
                'description' => 'A complete WooCommerce shop with local payments and delivery set up, so you can manage products and orders from the familiar WordPress dashboard.',
                'price' => 22000,
                'price_note' => 'One-time · starting price',
                'delivery_time' => '12–18 working days',
                'support_period' => '45 days free support',
                'features' => [
                    'WooCommerce store with up to 30 products uploaded',
                    'Product categories, variations and stock',
                    'bKash, SSLCommerz or Nagad + Cash on Delivery',
                    'Delivery zones and charges (inside / outside Dhaka)',
                    'Order emails, coupons and customer accounts',
                    'Mobile-friendly checkout',
                    'On-page SEO, caching and security hardening',
                ],
                'deliverables' => [
                    'Live store with SSL on your domain and hosting',
                    'WordPress admin and shop manager accounts',
                    'Test orders placed and verified before launch',
                    'Walkthrough on adding products and handling orders',
                ],
                'is_featured' => false,
                'visible' => true,
                'sort_order' => 4,
            ],
        ];
    }
}
