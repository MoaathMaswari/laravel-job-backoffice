<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Company;
use App\Models\Job;
use App\Models\JobCategory;
use App\Models\Resume;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::firstOrCreate([
            'email' => 'admin@admin.com',
        ],[
            'name' => 'Admin Moaath',
            'role' => 'admin',
            'password' => Hash::make('12345678'),
        ]);

        $jobData = json_decode(file_get_contents(database_path('seeders\data\job-data.json')),true);
        $applications = json_decode(file_get_contents(database_path('seeders\data\job-applications.json')),true);





        foreach($jobData['jobCategories'] as $category){
            $companyOwner = JobCategory::firstOrCreate([
                'name' => $category]);
            }

        foreach($jobData['companies'] as $company){
            $companyOwner = User::firstOrCreate([
                'email' => fake()->unique()->email(),
            ],[
                'name' => fake()->name(),
                'role' => 'company-owner',
                'password' => Hash::make('12345678'),
            ]);

            Company::firstOrCreate([
                'name' => $company['name'],
            ],[
                'address' => $company['address'],
                'industry' => $company['industry'],
                'website' => $company['website'],
                'owner_id' => $companyOwner->id
            ]);
                }

        foreach($jobData['jobVacancies'] as $job){
            $company = Company::where('name', $job['company'])->first();
            $category = JobCategory::where('name', $job['category'])->first();

            Job::firstOrCreate([
                'title' => $job['title'],
                'company_id' => $company->id,
            ],[
                'description' => $job['description'],
                'location' => $job['location'],
                'type' => $job['type'],
                'salary' => $job['salary'],
                'category_id' => $category->id,
            ]);
        }

        foreach($applications['jobApplications'] as $application){
            $job = Job::query()->inRandomOrder()->first();

            $user = User::query()->firstOrCreate([
                'email' => fake()->unique()->email(),
            ],[
                'name' => fake()->name(),
                'role' => 'job-seeker',
                'password' => Hash::make('12345678'),
            ]);

            $resume = Resume::firstOrCreate([
                'file_name' => $application['resume']['filename'],
                'file_url' => $application['resume']['fileUri'],
                'contact_details' => $application['resume']['contactDetails'],
                'summary' => $application['resume']['summary'],
                'skills' => $application['resume']['skills'],
                'experience' => $application['resume']['experience'],
                'education' => $application['resume']['education'],
                'user_id' => $user->id,
            ]);

            Application::firstOrCreate([
                'status' => $application['status'],
                'ai_score' => $application['aiGeneratedScore'],
                'ai_feedback' => $application['aiGeneratedFeedback'],
                'user_id' => $user->id,
                'job_id' => $job->id,
                'resume_id' => $resume->id,
            ]);
        }

    }
}
