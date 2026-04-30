<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\NewsCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class NewsCategoryrController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = "News Category"; 
        $categories = NewsCategory::latest()->get();
        return view('backend.admin.pages.newscategory.index', compact('title', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = "Create News Category";
        return view('backend.admin.pages.newscategory.create', compact('title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'serial' => 'required',
        ]);

        NewsCategory::create([
            'name' => $request->input('name'),
            'slug' => Str::slug($request->input('name')),
            'serial' => $request->input('serial'),
            'icon' => $request->input('icon'),
        ]);

        return redirect()->route('admin.newscategory.index')->with('success', 'News Category created successfully');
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
        $category = NewsCategory::findOrFail($id);
        $title = "Edit Category";
        return view('backend.admin.pages.newscategory.edit', compact('title', 'category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $this->validate($request, [
            'name' => 'required',
        ]);

        $category = NewsCategory::findOrFail($id);
        $category->update([
            'name' => $request->input('name'),
            'slug' => Str::slug($request->input('name')),
            'serial' => $request->input('serial'),
            'status' => $category->status,
        ]);
        toast('Category Updated... :)', 'success');
        return redirect()->route('admin.newscategory.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = NewsCategory::findOrFail($id);
        $category->delete();
        toast('Category Deleted... :)', 'success');
        return redirect()->route('admin.newscategory.index')->with('success', 'News Category deleted successfully');
    }
}
