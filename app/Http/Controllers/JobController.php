<?php

namespace App\Http\Controllers;

use App\Http\Requests\JobCreateRequest;
use App\Http\Requests\JobEditRequest;
use App\Models\Company;
use App\Models\Job;
use App\Models\JobCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobController extends Controller
{

    public $types = ['Full-time', 'Part-time', 'Remote'];
       /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {



        if(Auth::user()->role == 'admin'){
            $jobs = Job::query()->latest();
        }
        else{
            $jobs = Job::query()->latest()->where('company_id', '=', Auth::user()->companies()->first()->id);

        }

        if($request->input('archived') == true){
            $jobs->onlyTrashed();
        }

        $jobs = $jobs->paginate(10)->onEachSide(1);

        // $jobs->paginate(10)->onEachSide(1);

        return view('job.index', ['jobs' => $jobs]);
      }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $types = $this->types;
        $categories = JobCategory::all();
        $companies = Company::all();

        return view('job.create',compact('types', 'categories', 'companies'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(JobCreateRequest $request)
    {
        $validated = $request->validated();

        Job::create([
            'title' => $validated['title'],
            'location' => $validated['location'],
            'type' => $validated['type'],
            'salary' => $validated['salary'],
            'description' => $validated['description'],
            'category_id' => $validated['category_id'],
            'company_id' => $validated['company_id'],

        ]);
            return redirect()->route('jobs.index',)->with(['success' => 'Job added successfully']);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $job = Job::query()->findOrFail($id);
        return view('job.show',['job' => $job]);

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $job = job::query()->findOrFail($id);
        $types = $this->types;
        $categories = JobCategory::all();
        $companies = Company::all();

        return view('job.edit',compact('types', 'categories', 'companies', 'job'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(JobEditRequest $request, string $id)
    {
        $job = job::query()->findOrFail($id);
        $validated = $request->validated();

        $job->update([
            'title' => $validated['title'],
            'location' => $validated['location'],
            'type' => $validated['type'],
            'salary' => $validated['salary'],
            'description' => $validated['description'],
            'category_id' => $validated['category_id'],
            'company_id' => $validated['company_id'],

        ]);

        $fromShow = request()->query('fromShow');
        if($fromShow){
            return redirect()->route('jobs.show',$id)->with(['success' => 'Job updated successfully']);
        }
        return redirect()->route('jobs.index',)->with(['success' => 'Job updated successfully']);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $job = job::query()->findOrFail($id);
        $job->delete();

        return redirect()->route('jobs.index',)->with(['success' => 'job archived successfully']);

    }
    public function restore(string $id)
    {
        $job = job::query()->withTrashed()->findOrFail($id);
        $job->restore();

        return redirect()->route('jobs.index', ['archived' => true])->with(['success' => 'job activated successfully']);

    }
}
