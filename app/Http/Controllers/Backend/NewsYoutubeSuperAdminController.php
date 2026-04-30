<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\NewsYoutube;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class NewsYoutubeSuperAdminController extends Controller
{
     /**
     * Display a listing of the resource.
     */
    public function index()
    {  
        $title = "News with YouTube Video Youtube (Super Admin) "; 
        $news = NewsYoutube::latest()->get();
        return view('backend.admin.pages.newsyoutube.index', compact('title', 'news'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {  
        $title = "Create News with YouTube Video (Super Admin) ";
        $categories = NewsYoutube::latest()->get();
        return view('backend.admin.pages.newsyoutube.create', compact('title', 'categories'));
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
                   
        
        $newsYoutube = new NewsYoutube();
        $newsYoutube->title = $request->title;
        $newsYoutube->serial = $request->serial;
        $newsYoutube->slug = Str::slug($request->title);
        $newsYoutube->user_id = Auth::id();
        $newsYoutube->description = $request->description;
        $newsYoutube->link = $request->link;
        $newsYoutube->save();
        toast('Video Create success', 'success');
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
        $news = NewsYoutube::findOrFail($id);
        $title = "Edit News";
        return view('backend.admin.pages.newsyoutube.edit', compact('title', 'news'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {    
        // dd($request->all());
        $news = NewsYoutube::findOrFail($id);
        $news->title = $request->title;
        $news->slug = Str::slug($request->title);
        $news->user_id = Auth::id();
        $news->description = $request->description;
        $news->category_id = $request->category_id;
        $news->save();
        toast('Video Update success', 'success');
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $news = NewsYoutube::findOrFail($id);
        if(file_exists($news->image)){
            unlink($news->image);
        }
        $news->delete();
        toast('Post Delete success', 'success');
        return redirect()->back();
    }
}
