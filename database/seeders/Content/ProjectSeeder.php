<?php

namespace Database\Seeders\Content;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Seed the portfolio projects currently shown on the website.
     */
    public function run(): void
    {
        foreach ($this->rows() as $row) {
            Project::query()->updateOrCreate(['slug' => $row['slug']], $row);
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function rows(): array
    {
        return [
            [
                'title' => 'Hongkong Nextgen',
                'slug' => 'hongkong-nextgen',
                'category' => 'Laravel',
                'industry' => 'B2B / Electronics',
                'role' => 'Development & deployment',
                'url' => 'https://hknextgenint.com',
                'image' => 'assets/frontend/images/projects/hknextgen.jpg',
                'summary' => 'B2B corporate website for a global supplier of semiconductors, electronic components, IT products and testing equipment.',
                'description' => 'A corporate B2B website for a global supplier of semiconductors, electronic components, IT products and testing equipment. The site presents product sourcing information clearly and gives business customers a simple way to send inquiries.',
                'features' => [
                    'Product sourcing information',
                    'Business inquiry support',
                    'Corporate B2B layout',
                    'Fully responsive interface',
                ],
                'stack' => [
                    'PHP',
                    'Laravel MVC',
                    'MySQL',
                    'Responsive UI',
                ],
                'featured' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Euro Link',
                'slug' => 'euro-link',
                'category' => 'Laravel',
                'industry' => 'Education Consultancy',
                'role' => 'Development & deployment',
                'url' => 'https://eurolinkbd.com',
                'image' => 'assets/frontend/images/projects/eurolink.jpg',
                'summary' => 'Study abroad consultancy website covering university admissions, scholarships, study loans and student visa guidance.',
                'description' => 'A study abroad consultancy website that presents university admissions, scholarships, study loans and student visa guidance in one clear place for prospective students and their families.',
                'features' => [
                    'University admission information',
                    'Scholarship & study loan pages',
                    'Student visa guidance',
                    'Fully responsive interface',
                ],
                'stack' => [
                    'PHP',
                    'Laravel MVC',
                    'MySQL',
                    'Responsive UI',
                ],
                'featured' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Finact Advisory Training',
                'slug' => 'finact-advisory-training',
                'category' => 'Laravel',
                'industry' => 'Finance & Training',
                'role' => 'Development & deployment',
                'url' => 'https://finactadvisory.com',
                'image' => 'assets/frontend/images/projects/finact.jpg',
                'summary' => 'Corporate website showcasing accounting, auditing, financial advisory and professional training services.',
                'description' => 'A corporate website for a firm offering accounting, auditing, financial advisory and professional training services, designed to build trust and present each service clearly.',
                'features' => [
                    'Service showcase pages',
                    'Professional training information',
                    'Corporate look and feel',
                    'Fully responsive interface',
                ],
                'stack' => [
                    'PHP',
                    'Laravel MVC',
                    'MySQL',
                    'Responsive UI',
                ],
                'featured' => false,
                'sort_order' => 3,
            ],
            [
                'title' => 'Trip Travello',
                'slug' => 'trip-travello',
                'category' => 'Laravel',
                'industry' => 'Travel & Visa',
                'role' => 'Development & deployment',
                'url' => 'https://triptravello.com',
                'image' => 'assets/frontend/images/projects/triptravello.jpg',
                'summary' => 'Travel services website with flight and hotel booking assistance plus student, tourist, medical and work permit visa services.',
                'description' => 'A travel services website presenting flight and hotel booking assistance alongside student, tourist, medical and work permit visa services.',
                'features' => [
                    'Flight & hotel booking assistance',
                    'Visa services (student, tourist, medical, work permit)',
                    'Travel service showcase',
                    'Fully responsive interface',
                ],
                'stack' => [
                    'PHP',
                    'Laravel MVC',
                    'MySQL',
                    'Responsive UI',
                ],
                'featured' => true,
                'sort_order' => 4,
            ],
            [
                'title' => 'Nebula Web Service',
                'slug' => 'nebula-web-service',
                'category' => 'WordPress',
                'industry' => 'IT Services',
                'role' => 'Development & deployment',
                'url' => 'https://web.nebulaitbd.com',
                'image' => 'assets/frontend/images/projects/nebula-web.jpg',
                'summary' => 'Responsive IT services website showcasing web development, digital marketing, IT consulting and technology solutions.',
                'description' => 'A responsive WordPress website for an IT services company, showcasing web development, digital marketing, IT consulting and technology solutions.',
                'features' => [
                    'Service showcase',
                    'Responsive layouts',
                    'Easy content management',
                    'Theme & plugin customization',
                ],
                'stack' => [
                    'WordPress',
                    'Elementor',
                    'Responsive UI',
                ],
                'featured' => true,
                'sort_order' => 5,
            ],
            [
                'title' => 'Nebula Clipping Path',
                'slug' => 'nebula-clipping-path',
                'category' => 'WordPress',
                'industry' => 'Creative Services',
                'role' => 'Development & deployment',
                'url' => 'https://nebulaclippingpath.com',
                'image' => 'assets/frontend/images/projects/nebula-clipping.jpg',
                'summary' => 'WordPress website presenting photo editing, image retouching and clipping path services.',
                'description' => 'A WordPress website presenting photo editing, image retouching and clipping path services to international customers.',
                'features' => [
                    'Service pages',
                    'Visual-first presentation',
                    'Easy content management',
                    'Fully responsive interface',
                ],
                'stack' => [
                    'WordPress',
                    'Elementor',
                    'Responsive UI',
                ],
                'featured' => false,
                'sort_order' => 6,
            ],
            [
                'title' => 'Azwajun Fashion',
                'slug' => 'azwajun-fashion',
                'category' => 'WordPress',
                'industry' => 'Fashion',
                'role' => 'Development & deployment',
                'url' => 'https://azwajunfashion.com',
                'image' => 'assets/frontend/images/projects/azwajun.jpg',
                'summary' => 'Fashion website showcasing clothing collections and product information with a responsive browsing experience.',
                'description' => 'A fashion website showcasing clothing collections and product information, built for a smooth browsing experience on every device.',
                'features' => [
                    'Collection showcase',
                    'Product information pages',
                    'Responsive browsing experience',
                    'Easy content management',
                ],
                'stack' => [
                    'WordPress',
                    'Elementor',
                    'Responsive UI',
                ],
                'featured' => false,
                'sort_order' => 7,
            ],
            [
                'title' => 'Study In New Zealand',
                'slug' => 'study-in-new-zealand',
                'category' => 'WordPress',
                'industry' => 'Education Consultancy',
                'role' => 'Development & deployment',
                'url' => 'https://studynewzealand.net',
                'image' => 'assets/frontend/images/projects/studynz.jpg',
                'summary' => 'International education consultancy website presenting study opportunities and guidance for prospective students.',
                'description' => 'An international education consultancy website presenting study opportunities in New Zealand and practical guidance for prospective students.',
                'features' => [
                    'Study opportunity pages',
                    'Student guidance content',
                    'Easy content management',
                    'Fully responsive interface',
                ],
                'stack' => [
                    'WordPress',
                    'Elementor',
                    'Responsive UI',
                ],
                'featured' => false,
                'sort_order' => 8,
            ],
        ];
    }
}
