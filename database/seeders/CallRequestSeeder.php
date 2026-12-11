<?php

namespace Database\Seeders;

use App\Models\CallRequest;
use Illuminate\Database\Seeder;

class CallRequestSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['Aarav Mehta', '+91 98200 11001', 'aarav.mehta@example.com', 'Luxury Apartment', 'Morning', 'Interested in sea-facing 3 BHK homes in South Mumbai.', 'Homepage'],
            ['Diya Shah', '+91 98200 11002', 'diya.shah@example.com', 'Channel Partner', 'Afternoon', 'Please share details about your channel partner programme.', 'Channel Partners'],
            ['Kabir Patel', '+91 98200 11003', 'kabir.patel@example.com', 'Investment Advisory', 'Evening', 'Looking for a long-term residential investment in Mumbai.', 'Our Services'],
            ['Anaya Rao', '+91 98200 11004', 'anaya.rao@example.com', '2 BHK Property', 'Morning', 'Need options near Bandra with possession within one year.', 'Contact Us'],
            ['Vivaan Desai', '+91 98200 11005', 'vivaan.desai@example.com', 'Premium Package', 'Afternoon', 'I would like a consultation regarding the premium package.', 'Packages'],
            ['Ira Kapoor', '+91 98200 11006', 'ira.kapoor@example.com', 'Site Visit', 'Weekend', 'Please arrange a weekend site visit for shortlisted projects.', 'How We Work'],
            ['Arjun Nair', '+91 98200 11007', 'arjun.nair@example.com', '4 BHK Property', 'Evening', 'Seeking a spacious ready-to-move home in Worli.', 'Homepage'],
            ['Myra Joshi', '+91 98200 11008', 'myra.joshi@example.com', 'Resale Property', 'Morning', 'Need assistance selling and upgrading my current apartment.', 'Our Services'],
            ['Reyansh Malhotra', '+91 98200 11009', 'reyansh.m@example.com', 'Project Information', 'Afternoon', 'Please send the brochure and RERA details for current projects.', 'Channel Partners'],
            ['Sara Iyer', '+91 98200 11010', 'sara.iyer@example.com', 'Property Consultation', 'Evening', 'I need help creating a shortlist based on my budget.', 'Contact Us'],
        ];

        foreach ($rows as [$name, $mobile, $email, $interest, $time, $message, $source]) {
            CallRequest::updateOrCreate(
                ['email' => $email],
                ['name' => $name, 'mobile' => $mobile, 'interest' => $interest, 'preferred_time' => $time, 'message' => $message, 'source' => $source, 'status' => 'new'],
            );
        }
    }
}
