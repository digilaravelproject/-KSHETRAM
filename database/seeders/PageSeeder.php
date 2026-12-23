<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            ['home', 'Homepage', '/', 'frontend.index', 'frontend'],
            ['about', 'About Us', 'about.php', 'frontend.about', 'frontend'],
            ['channel-partners', 'Channel Partners', 'channel-partners.php', 'frontend.channel-partners', 'frontend'],
            ['services', 'Our Services', 'services.php', 'frontend.services', 'frontend'],
            ['process-and-guidance', 'Process & Guidance', 'process-and-guidance.php', 'frontend.process-and-guidance', 'frontend'],
            ['explore-opportunities', 'Explore Opportunities', 'explore-opportunities.php', 'frontend.explore-opportunities', 'frontend'],
            ['how-we-work', 'How We Work', 'how-we-work.php', 'frontend.how-we-work', 'frontend'],
            ['packages', 'Packages', 'packages.php', 'frontend.packages', 'frontend'],
            ['contact', 'Contact Us', 'contact.php', 'frontend.contact', 'frontend'],
            ['privacy-policy', 'Privacy Policy', 'privacy-policy', null, 'static'],
            ['disclaimer', 'Disclaimer', 'disclaimer', null, 'static'],
            ['terms-and-conditions', 'Terms & Conditions', 'terms-and-conditions', null, 'static'],
        ];

        foreach ($pages as [$slug, $title, $uri, $view, $kind]) {
            Page::updateOrCreate(['slug' => $slug], compact('title', 'uri', 'kind') + ['view_name' => $view]);
        }
    }
}
