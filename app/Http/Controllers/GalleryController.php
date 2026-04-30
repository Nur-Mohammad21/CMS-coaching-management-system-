<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gallery;

class GalleryController extends Controller
{
    public function index()
    {
        $title = "Gallery Management";
        $galleries = Gallery::latest()->get();
        return view('backend.gallery.gallery', compact('title', 'galleries'));
    }
    public function front()
    {
        $title = "Gallery - Images";
        $galleries = Gallery::where('type', 'image')->latest()->get();
        return view('frontend.gallery.gallery', compact('title', 'galleries'));
    }
    
    public function frontvideo()
    {
        $title = "Gallery - Videos";
        $galleries = Gallery::where('type', 'video')->latest()->get();
        return view('frontend.gallery.frontvideo', compact('title', 'galleries'));
    }


    public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'type' => 'required|in:image,video',
        'image' => 'required_if:type,image|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        'video' => 'required_if:type,video|mimes:mp4,mov,avi,webm|max:102400', // 100MB max
    ]);

    $filePath = null;

    if ($request->type === 'image' && $request->hasFile('image')) {
        $file = $request->file('image');
        $fileName = uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('img'), $fileName);
        $filePath = '/public/img/' . $fileName;
    }

    if ($request->type === 'video' && $request->hasFile('video')) {
        $file = $request->file('video');
        $fileName = uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('img'), $fileName);
        $filePath = '/public/img/' . $fileName;
    }

    Gallery::create([
        'title' => $request->title,
        'type' => $request->type,
        'image_path' => $filePath,
    ]);

    return redirect()->back()->with('success', 'Gallery item added successfully.');
}


    // Show Edit Form
public function edit($id)
{
    $title = "Edit Gallery Item";
    $gallery = Gallery::findOrFail($id);
    return view('backend.gallery.edit', compact('title', 'gallery'));
}

// Update Gallery
public function update(Request $request, $id)
{
    $gallery = Gallery::findOrFail($id);

    $request->validate([
        'title' => 'required|string|max:255',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

    $data = [
        'title' => $request->title,
    ];

    if ($request->hasFile('image')) {
        // delete old image
        if (file_exists(public_path($gallery->image_path))) {
            unlink(public_path($gallery->image_path));
        }

        $image = $request->file('image');
        $imageName = uniqid() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('gallery'), $imageName);
        $data['image_path'] = 'gallery/' . $imageName;
    }

    $gallery->update($data);

    return redirect()->route('gallery.index')->with('success', 'Gallery updated successfully.');
}

// Delete Gallery
public function destroy($id)
{
    $gallery = Gallery::findOrFail($id);

    if (file_exists(public_path($gallery->image_path))) {
        unlink(public_path($gallery->image_path));
    }

    $gallery->delete();

    return redirect()->back()->with('success', 'Gallery deleted successfully.');
}

}
