<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryCreateRequest;
use App\Http\Requests\CategoryEditRequest;
use App\Models\JobCategory;
use Illuminate\Http\Request;

class JobCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $categories = JobCategory::query()->latest();

        if($request->input('archived') == true){
            $categories->onlyTrashed();
        }

        $categories = $categories->paginate(10)->onEachSide(1);

        // $categories->paginate(10)->onEachSide(1);

        return view('category.index', ['categories' => $categories]);    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('category.create',);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CategoryCreateRequest $request)
    {
        JobCategory::create($request->only('name'));
            return redirect()->route('categories.index',)->with(['success' => 'Job category added successfully']);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $category = JobCategory::query()->findOrFail($id);
        return view('category.edit',['category' => $category]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CategoryEditRequest $request, string $id)
    {
        $category = JobCategory::query()->findOrFail($id);
        $category->update($request->only('name'));

        return redirect()->route('categories.index',)->with(['success' => 'Job category updated successfully']);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = JobCategory::query()->findOrFail($id);
        $category->delete();

        return redirect()->route('categories.index',)->with(['success' => 'Job category archived successfully']);

    }
    public function restore(string $id)
    {
        $category = JobCategory::query()->withTrashed()->findOrFail($id);
        $category->restore();

        return redirect()->route('categories.index', ['archived' => true])->with(['success' => 'Job category activated successfully']);

    }
}
