<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;
use App\Http\Requests\ApplicationEditRequest;
use Illuminate\Cache\StorageStore;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $applications = Application::query()->latest();


        if(Auth::user()->role == 'admin'){
            $applications = Application::query()->latest()->whereHas('job', function($job){
                $job->whereNull('deleted_at');
            });
        }
        else{
            $applications = Application::query()->latest()->whereHas('job', function($job){
                $job->where('company_id', '=', Auth::user()->companies()->first()->id)
                ->whereNull('deleted_at');
            });

        }
        if($request->input('archived') == true){
            $applications->onlyTrashed();
        }

        $applications = $applications->paginate(10)->onEachSide(1);

        // $jobs->paginate(10)->onEachSide(1);

        return view('application.index', ['applications' => $applications]);
      }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $application = Application::query()->findOrFail($id);
        return view('application.show',['application' => $application]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $application = Application::query()->findOrFail($id);

        return view('application.edit',['application' => $application]);
       }

    /**
     * Update the specified resource in storage.
     */
    public function update(ApplicationEditRequest $request, string $id)
    {
        $application = Application::query()->findOrFail($id);
        $application->update([
            'status' => $request->input('status'),
        ]);

        $fromShow = request()->query('fromShow');
        if($fromShow){
            return redirect()->route('applications.show',$id)->with(['success' => 'Status updated successfully']);
        }
        return redirect()->back()->with(['success' => 'Status updated successfully']);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $application = Application::query()->findOrFail($id);
        $application->delete();

        return redirect()->route('applications.index',)->with(['success' => 'Application archived successfully']);

    }
    public function restore(string $id)
    {
        $application = Application::query()->withTrashed()->findOrFail($id);
        $application->restore();

        return redirect()->route('applications.index', ['archived' => true])->with(['success' => 'Application activated successfully']);

    }

    public function pdfview(Request $request){

        try{

            $fileStream = Storage::disk('google')->get($request->file_url);

            return response($fileStream, 200)
                ->header('Content-Type', 'application/pdf');
        }catch(\Exception $e){
            return redirect()->back()->with(['fail' => 'Connection error! Check your internet connection']);
        }

    }
}
