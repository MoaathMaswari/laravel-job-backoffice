<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Job;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(){
        $data = [];
        if(Auth::user()->role == 'admin'){
            $data = $this->admin();
        }
        else{
            $data = $this->companyOwner();
        }

        return view('dashboard', compact('data'));
    }


    private function admin(){
        $activeUsers = User::where('last_login_at', '>=', now()->subDays(30))
        ->where('role', '=', 'job-seeker')->count();

        $activeJobs = Job::whereNull('deleted_at')->count();

        $activeApplications = Application::whereNull('deleted_at')->count();

        $mostAppliedJobs = Job::withCount('applications as totalCount')
        ->whereNull('deleted_at')->orderByDesc('totalCount')
        ->limit(5)->get();

        $jobConversionRates = Job::withCount('applications as totalCount')
        ->whereNull('deleted_at')->orderByDesc('totalCount')
        ->limit(5)->get()
        ->map(function($job){
            if($job->views > 0){
                $job->rate = round(($job->totalCount / $job->views) * 100, 2);
            }
            else{
                $job->rate = 0;
            }
            return $job;
        });

        $data = [
            'activeUsers' => $activeUsers,
            'activeJobs' => $activeJobs,
            'activeApplications' => $activeApplications,
            'mostAppliedJobs' => $mostAppliedJobs,
            'jobConversionRates' => $jobConversionRates
        ];

        return $data;
    }

    private function companyOwner(){
        $company = Auth::user()->companies()->first();
        $activeUsers = User::where('last_login_at', '>=', now()->subDays(30))
        ->where('role', '=', 'job-seeker')
        ->whereHas('applications',fn($application) =>
            $application->whereIn('job_id',$company->jobs->pluck('id'))
        )->count();


        $activeJobs = $company->jobs->count();

        $activeApplications = Application::whereIn('job_id',  $company->jobs->pluck('id'))->count();

        $mostAppliedJobs = Job::withCount('applications as totalCount')
        ->where('company_id', '=', $company->id)
        ->whereNull('deleted_at')->orderByDesc('totalCount')
        ->limit(5)->get();

        $jobConversionRates = Job::withCount('applications as totalCount')
        ->where('company_id', '=', $company->id)
        ->whereNull('deleted_at')->orderByDesc('totalCount')
        ->limit(5)->get()
        ->map(function($job){
            if($job->views > 0){
                $job->rate = round(($job->totalCount / $job->views) * 100, 2);
            }
            else{
                $job->rate = 0;
            }
            return $job;
        });

        $data = [
            'activeUsers' => $activeUsers,
            'activeJobs' => $activeJobs,
            'activeApplications' => $activeApplications,
            'mostAppliedJobs' => $mostAppliedJobs,
            'jobConversionRates' => $jobConversionRates
        ];

        return $data;
    }
}
