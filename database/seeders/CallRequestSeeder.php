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
            ['Advait Kulkarni', '+91 98200 11011', 'advait.kulkarni@example.com', '3 BHK Property', 'Morning', 'Looking for a three-bedroom home with strong connectivity.', 'Homepage'],
            ['Kiara Menon', '+91 98200 11012', 'kiara.menon@example.com', 'Site Visit', 'Weekend', 'Please schedule a private viewing this weekend.', 'Channel Partners'],
            ['Dhruv Bansal', '+91 98200 11013', 'dhruv.bansal@example.com', 'Investment Advisory', 'Afternoon', 'Interested in early-stage projects with appreciation potential.', 'Our Services'],
            ['Aisha Fernandes', '+91 98200 11014', 'aisha.fernandes@example.com', 'Ready to Move', 'Evening', 'Need ready-to-move options close to Lower Parel.', 'Contact Us'],
            ['Rohan Chawla', '+91 98200 11015', 'rohan.chawla@example.com', 'Luxury Apartment', 'Morning', 'Please share premium sea-view options and floor plans.', 'Homepage'],
            ['Meera Sethi', '+91 98200 11016', 'meera.sethi@example.com', 'Home Upgrade', 'Afternoon', 'Planning to upgrade from a two-bedroom to a larger home.', 'Packages'],
            ['Neil Dsouza', '+91 98200 11017', 'neil.dsouza@example.com', 'Project Information', 'Evening', 'Would like possession dates and payment plans for shortlisted projects.', 'Channel Partners'],
            ['Tara Agrawal', '+91 98200 11018', 'tara.agrawal@example.com', '2 BHK Property', 'Morning', 'Searching for a two-bedroom property near business districts.', 'Homepage'],
            ['Yash Oberoi', '+91 98200 11019', 'yash.oberoi@example.com', 'Premium Package', 'Weekend', 'I would like to understand the premium advisory service.', 'Packages'],
            ['Naina Krishnan', '+91 98200 11020', 'naina.krishnan@example.com', 'Property Consultation', 'Afternoon', 'Please call to discuss budget, location and configuration choices.', 'Contact Us'],
        ];

        foreach ($rows as [$name, $mobile, $email, $interest, $time, $message, $source]) {
            CallRequest::updateOrCreate(
                ['email' => $email],
                ['name' => $name, 'mobile' => $mobile, 'interest' => $interest, 'preferred_time' => $time, 'message' => $message, 'source' => $source, 'status' => 'new'],
            );
        }
    }
}
