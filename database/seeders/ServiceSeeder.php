<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        Service::create([
            'title' => 'Web Design',
            'description' => 'Professional website design services for businesses and startups.',
            'scope' => 'Available web design, SEO optimized websites, and modern UI/UX solutions.',
            'image' => 'services/web-design.jpg',
            'url' => 'web-design',
            'lists' => json_encode([
                'Responsive design',
                'SEO optimized',
                'Fast loading speed',
                'Modern UI/UX'
            ]),
        ]);

        Service::create([
            'title' => 'Digital Marketing',
            'description' => 'Complete digital marketing solutions to grow your brand online.',
            'scope' => 'Social media marketing, Google Ads, and content marketing strategies.',
            'image' => 'services/digital-marketing.jpg',
            'url' => 'digital-marketing',
            'lists' => json_encode([
                'Social Media Marketing',
                'Google Ads',
                'Content Marketing',
                'Email Campaigns'
            ]),
        ]);
    }
}