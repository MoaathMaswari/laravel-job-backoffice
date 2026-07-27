<?php

namespace App\Http\Controllers;

use App\Http\Requests\CompanyCreateRequest;
use App\Http\Requests\CompanyEditRequest;
use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CompanyController extends Controller
{
     public $industries = ['Technology', 'Finance', 'Healthcare', 'Education', 'Manufaturing', 'Retail', 'Other'];
       /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $companies = Company::query()->latest();

        if($request->input('archived') == true){
            $companies->onlyTrashed();
        }

        $companies = $companies->paginate(10)->onEachSide(1);

        // $companies->paginate(10)->onEachSide(1);

        return view('company.index', ['companies' => $companies]);    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $industries = $this->industries;
        return view('company.create', compact('industries'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CompanyCreateRequest $request)
    {
        $owner = User::query()->create([
            'name' => $request->input('owner'),
            'email' => $request->input('email'),
            'password' => Hash::make($request->input('password')),
            'role' => 'company-owner'
        ]);

        if(!$owner){

            return redirect()->route('companies.index',)->with(['fail' => 'Owner could not be added!']);
        }

        Company::create([
            'name' => $request->input('name'),
            'address' => $request->input('address'),
            'industry' => $request->input('industry'),
            'website' => $request->input('website'),
            'owner_id' => $owner->id,
        ]);
            return redirect()->route('companies.index',)->with(['success' => 'Company added successfully']);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $company = Company::query()->findOrFail($id);
        return view('company.show',['company' => $company]);

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $company = Company::query()->findOrFail($id);
        $industries = $this->industries;

        return view('company.edit',['company' => $company, 'industries' => $industries]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CompanyEditRequest $request, string $id)
    {
        $company = Company::query()->findOrFail($id);
        $company->update([
            'name' => $request->input('name'),
            'address' => $request->input('address'),
            'industry' => $request->input('industry'),
            'website' => $request->input('website'),
        ]);

        $fromShow = request()->query('fromShow');

        $fromShow = request()->query('fromShow');
        if(Auth::user()->role == 'admin')
        {
            if($fromShow){
                return redirect()->route('companies.show',$id)->with(['success' => 'Company updated successfully']);
            }
            return redirect()->route('companies.index',)->with(['success' => 'Company updated successfully']);
        }
        else
        {
            if($fromShow){
                return redirect()->route('my-company.show',$id)->with(['success' => 'Company updated successfully']);
            }
            return redirect()->route('my-company.index',)->with(['success' => 'Company updated successfully']);
            }

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $company = Company::query()->findOrFail($id);
        $company->delete();

        return redirect()->route('companies.index',)->with(['success' => 'Company archived successfully']);

    }
    public function restore(string $id)
    {
        $company = Company::query()->withTrashed()->findOrFail($id);
        $company->restore();

        return redirect()->route('companies.index', ['archived' => true])->with(['success' => 'Company activated successfully']);

    }
}
