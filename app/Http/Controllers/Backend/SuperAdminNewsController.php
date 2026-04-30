<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\NewsCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SuperAdminNewsController extends Controller
{
   /**
     * Display a listing of the resource.
     */
    public function index()
    { 
        $title = "News Room (Super Admin)"; 
        $news = News::latest()->get();
        return view('backend.admin.pages.newssuperadmin.index', compact('title', 'news'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = "Create News (Super Admin)";
        $categories = NewsCategory::latest()->get();
        return view('backend.admin.pages.newssuperadmin.create', compact('title', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       
        // $request->validate([
        //     'title' => 'required',
        //     'description' => 'required',
        //     'category_id' => 'required',
        //     'image' => 'required|image',
        // ]);
                   

        $news = new News();
        $news->title = $request->title;
        $news->slug = Str::slug($request->title);
        $news->user_id = Auth::id();
        $news->description = $request->description;
        $news->category_id = $request->category_id;
        $news->serial = $request->serial;
        $news->image = uploadImage($request);
        $news->save();
        toast('Post Create success', 'success');
        return redirect()->back();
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
        $news = News::findOrFail($id);
        $categories = NewsCategory::latest()->get();
        $title = "Edit News (Super Admin) ";
        $categories = NewsCategory::latest()->get();
        return view('backend.admin.pages.newssuperadmin.edit', compact('title', 'news','categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {    
        dd($request->all());
        $news = News::findOrFail($id);
        $news->title = $request->title;
        $news->slug = Str::slug($request->title);
        $news->user_id = Auth::id();
        $news->description = $request->description;
        $news->category_id = $request->category_id;
        $news->serial = $request->serial;
        if ($request->hasFile('image')) {
            $news->image = uploadImage($request);
        }
        $news->save();
        toast('Post Update success', 'success');
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $news = News::findOrFail($id);
        if(file_exists($news->image)){
            unlink($news->image);
        }
        $news->delete();
        toast('Post Delete success', 'success');
        return redirect()->back();
    }

    public function publishedNews($id){
            
        $news = News::findOrFail($id);
        $news->status = 1;
        $news->save();
        toast('Post Publish success', 'success');
        return redirect()->back();
    }

    public function unpublishedNews($id){
        $news = News::findOrFail($id);
        $news->status = 0;
        $news->save();
        toast('Post Unpublish success', 'success');
        return redirect()->back();
    }
}
