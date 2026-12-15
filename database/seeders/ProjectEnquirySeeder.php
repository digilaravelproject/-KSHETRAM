<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\ProjectEnquiry;
use Illuminate\Database\Seeder;

class ProjectEnquirySeeder extends Seeder
{
    public function run(): void
    {
        $projects = Project::where('active', true)->orderBy('id')->get();
        if ($projects->isEmpty()) {
            return;
        }

        $firstNames = ['Aarav','Diya','Vihaan','Ananya','Arjun','Isha','Kabir','Meera','Rohan','Sara','Aditya','Nisha','Kunal','Priya','Rahul','Sneha','Vikram','Neha','Siddharth','Kavya'];
        $lastNames = ['Shah','Mehta','Patel','Kapoor','Malhotra','Desai','Joshi','Nair','Rao','Iyer'];
        foreach ($firstNames as $index => $firstName) {
            $project = $projects[$index % $projects->count()];
            $name = $firstName.' '.$lastNames[$index % count($lastNames)];
            ProjectEnquiry::updateOrCreate(['email' => 'project.lead'.($index + 1).'@example.com'], [
                'project_id' => $project->id,
                'name' => $name,
                'mobile' => '+91 98200 '.str_pad((string) (11000 + $index), 5, '0', STR_PAD_LEFT),
                'preferred_configuration' => $index % 3 === 0 ? '3 BHK' : ($index % 3 === 1 ? '4 BHK' : 'Flexible'),
                'message' => $index % 2 ? 'Please share the brochure, payment plan and available viewing slots.' : 'I would like to arrange a private project visit this week.',
                'status' => $index < 12 ? 'new' : 'viewed',
                'ip_address' => '127.0.0.1',
            ]);
        }
    }
}
