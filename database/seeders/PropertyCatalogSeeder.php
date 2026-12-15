<?php

namespace Database\Seeders;

use App\Models\Builder;
use App\Models\Page;
use App\Models\Project;
use Illuminate\Database\Seeder;

class PropertyCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $builders = [
            ['aurum-estates', 'Aurum Estates', 'Aurum-Estates-Arch-Logo-1-1-2.png'],
            ['elegant-lotus-court', 'Elegant Lotus Court', 'Elegant-Lotus-Court-Logo-2-1-2.png'],
            ['heritage-arc', 'Heritage Arc', 'Heritage-Arc-Architectural-Logo-1-1-2.png'],
            ['marine-crest', 'Marine Crest', 'Marine-Crest-Skyscraper-Waves-Logo-1-1-2.png'],
            ['oakline-realty', 'Oakline Realty', 'Oakline-Realty-Gold-Leaf-Logo-1-1-2.png'],
            ['pinnacle-reserve', 'Pinnacle Reserve', 'Pinnacle-Reserve-Logo-1-1-2.png'],
            ['vistara-homes', 'Vistara Homes', 'Vistara-Homes-Gold-House-Logo-1-1-2.png'],
            ['sapphire-landmark', 'Sapphire Landmark', 'sapphire_landmark_logo_4-1-1-2.png'],
        ];

        foreach ($builders as [$slug, $name, $logo]) {
            $page = Page::updateOrCreate(
                ['slug' => 'builder-'.$slug],
                ['title' => 'Builder · '.$name, 'uri' => 'builders/'.$slug, 'kind' => 'builder', 'view_name' => null]
            );
            Builder::updateOrCreate(['slug' => $slug], [
                'name' => $name,
                'logo_path' => 'assets/uploads/2026/11/'.$logo,
                'intro' => 'A trusted Mumbai developer presenting thoughtfully planned residences with clear documentation and dependable delivery standards.',
                'years_experience' => '18+ Yrs',
                'sqft_delivered' => '4.2M',
                'happy_families' => '1,400+',
                'benefits' => [
                    ['title' => '100% MahaRERA Compliant', 'description' => 'Every parcel, title deed, and construction milestone is independently reviewed and clearly documented.'],
                    ['title' => 'Global Architectural Pedigree', 'description' => 'Collaborations with acclaimed architects create purposeful homes with enduring design value.'],
                    ['title' => 'Low-Density Exclusivity', 'description' => 'Thoughtful planning, private arrival experiences and generous open spaces for everyday calm.'],
                ],
                'page_id' => $page->id,
                'active' => true,
            ]);
        }

        $aurum = Builder::where('slug', 'aurum-estates')->firstOrFail();
        $projects = [
            ['aurum-veranda', 'Aurum Veranda', 'Under Construction', 'Prabhadevi, South Mumbai', '₹ 9.2 Cr Onwards', 'P51900041982', 'South-Mumbai-Residences-at-Dusk-1-1-1-1.png', '3 & 4 BHK Deck Homes', '1,850 – 2,680 sq. ft.', 'Jun 2027', '42 Storeys', '112 Residences'],
            ['aurum-horizon', 'Aurum Horizon', 'New Launch', 'Worli Sea Face, South Mumbai', '₹ 12.5 Cr Onwards', 'P51900051234', 'Luxury-Waterfront-Tower-at-Sunset-1-1-1-1-1-1.png', '3 & 4 BHK Sea-Facing', '2,150 – 3,800 sq. ft.', 'Dec 2028', '52 Storeys', '96 Residences'],
            ['aurum-atelier', 'Aurum Atelier', 'Under Construction', 'Cuffe Parade, South Mumbai', '₹ 16.8 Cr Onwards', 'P51900049821', 'Sunset-Oceanfront-Luxury-Living-Room-1-1-1.png', '3 & 4 BHK Boutique', '2,400 – 3,500 sq. ft.', 'Mar 2027', '28 Storeys', '54 Residences'],
            ['aurum-reserve', 'Aurum Reserve', 'Ready to Move', 'Bandra West, Mumbai', '₹ 7.4 Cr Onwards', 'P51800038910', 'Bandra-Residences-at-Golden-Hour-1-1-1.png', '3 BHK Residences', '1,650 – 2,100 sq. ft.', 'Ready', '22 Storeys', '72 Residences'],
        ];

        foreach ($projects as $index => $data) {
            [$slug, $name, $status, $location, $price, $rera, $image, $configuration, $area, $possession, $elevation, $units] = $data;
            $page = Page::updateOrCreate(
                ['slug' => 'project-'.$slug],
                ['title' => 'Project · '.$name, 'uri' => 'projects/'.$slug, 'kind' => 'project', 'view_name' => null]
            );
            Project::updateOrCreate(['slug' => $slug], [
                'builder_id' => $aurum->id, 'page_id' => $page->id, 'name' => $name,
                'status' => $status, 'location' => $location, 'starting_price' => $price,
                'rera_number' => $rera, 'hero_image' => 'assets/uploads/2026/11/'.$image,
                'configuration' => $configuration, 'carpet_area' => $area,
                'possession' => $possession, 'elevation' => $elevation, 'total_units' => $units,
                'summary' => 'A thoughtfully planned luxury address combining refined architecture, generous light and effortless connectivity to Mumbai.',
                'overview' => 'Designed around light, landscape and privacy, these residences balance calm interiors, considered outdoor living and excellent access to the city.',
                'highlights' => ['Deep landscaped decks and considered outdoor living', 'Efficient planning with excellent natural light', 'Premium resident amenities and arrival experience', 'Clear MahaRERA documentation and advisory support'],
                'gallery_images' => ['assets/uploads/2026/11/Luxury-Waterfront-Tower-at-Sunset-1-1-1-1-1-1.png', 'assets/uploads/2026/11/Sunset-Oceanfront-Luxury-Living-Room-1-1-1.png'],
                'active' => true, 'sort_order' => $index + 1,
            ]);
        }

        $additionalProjects = [
            ['elegant-lotus-court', 'lotus-garden-residences', 'Lotus Garden Residences', 'Andheri West, Mumbai', '₹ 4.8 Cr Onwards', 'Powai-Lakefront-Luxury-Courtyard-1-1-1-1.png'],
            ['heritage-arc', 'heritage-house', 'Heritage House', 'Fort, South Mumbai', '₹ 8.6 Cr Onwards', 'South-Mumbai-Residences-at-Dusk-1-1-1-1.png'],
            ['marine-crest', 'marine-crest-one', 'Marine Crest One', 'Worli, South Mumbai', '₹ 11.2 Cr Onwards', 'Luxury-Waterfront-Tower-at-Sunset-1-1-1-1-1-2-1.png'],
            ['oakline-realty', 'oakline-gardens', 'Oakline Gardens', 'Powai, Mumbai', '₹ 3.9 Cr Onwards', 'Powai-Lakefront-Luxury-Courtyard-1-1-2.png'],
            ['pinnacle-reserve', 'pinnacle-private', 'Pinnacle Private', 'Malabar Hill, Mumbai', '₹ 18 Cr Onwards', 'Sunset-Oceanfront-Luxury-Living-Room-1-1.png'],
            ['vistara-homes', 'vistara-family-homes', 'Vistara Family Homes', 'Thane West', '₹ 2.1 Cr Onwards', 'Bandra-Residences-at-Golden-Hour-1-1-1.png'],
            ['sapphire-landmark', 'sapphire-central', 'Sapphire Central', 'Dadar, Mumbai', '₹ 5.4 Cr Onwards', 'Luxury-Waterfront-Tower-at-Sunset-1-1-1-1-1-3-1.png'],
        ];

        foreach ($additionalProjects as $index => [$builderSlug, $slug, $name, $location, $price, $image]) {
            $builder = Builder::where('slug', $builderSlug)->firstOrFail();
            $page = Page::updateOrCreate(
                ['slug' => 'project-'.$slug],
                ['title' => 'Project · '.$name, 'uri' => 'projects/'.$slug, 'kind' => 'project', 'view_name' => null]
            );
            Project::updateOrCreate(['slug' => $slug], [
                'builder_id' => $builder->id, 'page_id' => $page->id, 'name' => $name,
                'status' => 'Under Construction', 'location' => $location, 'starting_price' => $price,
                'rera_number' => 'P51'.str_pad((string) (900050000 + $index), 9, '0', STR_PAD_LEFT),
                'hero_image' => 'assets/uploads/2026/11/'.$image,
                'configuration' => '2, 3 & 4 BHK Residences', 'carpet_area' => '1,250 – 2,850 sq. ft.',
                'possession' => 'Dec 2028', 'elevation' => '32 Storeys', 'total_units' => '84 Residences',
                'summary' => 'A carefully selected Mumbai address with refined residences, quality amenities and transparent project documentation.',
                'overview' => 'A considered residential address balancing architecture, landscape, privacy and straightforward connectivity across Mumbai.',
                'highlights' => ['Thoughtfully planned residences', 'Quality amenities and landscaped spaces', 'Well-connected Mumbai location', 'Clear project documentation'],
                'gallery_images' => ['assets/uploads/2026/11/Sunset-Oceanfront-Luxury-Living-Room-1-1-1.png'],
                'active' => true, 'sort_order' => 1,
            ]);
        }

        $desiredCounts = [
            'aurum-estates' => 4, 'elegant-lotus-court' => 2, 'heritage-arc' => 3,
            'marine-crest' => 3, 'oakline-realty' => 5, 'pinnacle-reserve' => 2,
            'vistara-homes' => 6, 'sapphire-landmark' => 3,
        ];
        $fallbackImages = [
            'South-Mumbai-Residences-at-Dusk-1-1-1-1.png',
            'Powai-Lakefront-Luxury-Courtyard-1-1-1-1.png',
            'Luxury-Waterfront-Tower-at-Sunset-1-1-1-1-1-2-1.png',
            'Sunset-Oceanfront-Luxury-Living-Room-1-1-1.png',
        ];
        foreach ($desiredCounts as $builderSlug => $target) {
            $builder = Builder::where('slug', $builderSlug)->firstOrFail();
            for ($number = $builder->projects()->count() + 1; $number <= $target; $number++) {
                $slug = $builderSlug.'-residence-'.$number;
                $name = $builder->name.' Residence '.$number;
                $page = Page::updateOrCreate(['slug' => 'project-'.$slug], [
                    'title' => 'Project · '.$name, 'uri' => 'projects/'.$slug, 'kind' => 'project', 'view_name' => null,
                ]);
                Project::updateOrCreate(['slug' => $slug], [
                    'builder_id' => $builder->id, 'page_id' => $page->id, 'name' => $name,
                    'status' => $number % 2 ? 'Under Construction' : 'New Launch',
                    'location' => 'Mumbai, Maharashtra', 'starting_price' => 'Price on Request',
                    'rera_number' => 'P51'.str_pad((string) (910000000 + $builder->id * 100 + $number), 9, '0', STR_PAD_LEFT),
                    'hero_image' => 'assets/uploads/2026/11/'.$fallbackImages[$number % count($fallbackImages)],
                    'configuration' => '2, 3 & 4 BHK Residences', 'carpet_area' => '1,250 – 2,850 sq. ft.',
                    'possession' => 'Dec 2028', 'elevation' => '32 Storeys', 'total_units' => '84 Residences',
                    'summary' => 'A thoughtfully planned Mumbai residence with quality amenities and transparent project documentation.',
                    'overview' => 'Designed for comfortable urban living with efficient layouts, landscaped spaces and straightforward access to key Mumbai districts.',
                    'highlights' => ['Efficient residential planning', 'Landscaped resident amenities', 'Connected Mumbai location', 'Clear MahaRERA documentation'],
                    'gallery_images' => ['assets/uploads/2026/11/Sunset-Oceanfront-Luxury-Living-Room-1-1-1.png'],
                    'active' => true, 'sort_order' => $number,
                ]);
            }
        }
    }
}
