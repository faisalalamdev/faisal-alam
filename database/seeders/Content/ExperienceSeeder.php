<?php

namespace Database\Seeders\Content;

use App\Models\Experience;
use Illuminate\Database\Seeder;

class ExperienceSeeder extends Seeder
{
    /**
     * Seed the jobs, education and training shown on the Experience page.
     */
    public function run(): void
    {
        foreach ($this->rows() as $index => $row) {
            Experience::query()->updateOrCreate(
                ['type' => $row['type'], 'title' => $row['title'], 'org' => $row['org']],
                $row + ['sort_order' => $index + 1],
            );
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function rows(): array
    {
        return [
            [
                'type' => 'Job',
                'title' => 'Full Stack Developer',
                'org' => 'Nebula IT',
                'start_label' => 'Oct 2024',
                'end_label' => 'Present',
                'points' => [
                    'Develop, customize and deploy Laravel-based websites and web applications for corporate and business clients.',
                    'Build and maintain responsive WordPress websites using Elementor, WooCommerce, themes and plugins.',
                    'Develop frontend interfaces and backend functionality using PHP, Laravel MVC and MySQL.',
                    'Integrate Country and Airline APIs to retrieve and process external data within web applications.',
                    'Integrate payment gateways including SSLCommerz, Stripe, PayPal and bKash for online payment workflows.',
                    'Conduct end-to-end testing of complete projects, including functionality, user workflows and payment processes.',
                    'Configure hosting and databases, troubleshoot issues, improve usability and collaborate with clients.',
                ],
            ],
            [
                'type' => 'Job',
                'title' => 'Web Developer',
                'org' => 'AOneDevs',
                'start_label' => 'Dec 2021',
                'end_label' => 'Sep 2024',
                'points' => [
                    'Developed responsive website interfaces using HTML5, CSS3, Bootstrap, Sass and jQuery.',
                    'Built and maintained PHP and Laravel applications with MySQL database integration.',
                    'Customized WordPress themes, layouts, plugins and functionality according to client requirements.',
                    'Integrated third-party APIs and payment gateway functionality where required by project specifications.',
                    'Conducted functional testing, debugging, troubleshooting and production deployment.',
                ],
            ],
            ['type' => 'Education', 'title' => 'B.Sc. in Computer Science & Engineering', 'org' => 'Northern University Bangladesh', 'start_label' => null, 'end_label' => '2020', 'points' => []],
            ['type' => 'Education', 'title' => 'GCE A Level (Science)', 'org' => 'British Council', 'start_label' => null, 'end_label' => '2016', 'points' => []],
            ['type' => 'Education', 'title' => 'GCE O Level (Science)', 'org' => 'BAF Shaheen English Medium School', 'start_label' => null, 'end_label' => '2012', 'points' => []],
            ['type' => 'Training', 'title' => 'Frontend Developer', 'org' => 'Pixelnet Technologies Ltd.', 'start_label' => null, 'end_label' => 'October 2021', 'points' => []],
            ['type' => 'Training', 'title' => 'Web Designer', 'org' => 'Nebulas IT', 'start_label' => null, 'end_label' => 'November 2019', 'points' => []],
        ];
    }
}
