<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gallery;
use App\Models\Prospectus;
use App\Models\Publications;

class PageController extends Controller
{
    public function prospectus()
    {
        $prospectuses = Prospectus::latest()->get();
        return view('prospectus', compact('prospectuses'));
    }
    public function services()
    {
        
        return view('services');
    }

    public function publications()
    {
        $prospectuses = Publications::latest()->get();
        return view('publications', compact('prospectuses'));
    }
    public function index()
    {
        $prospectuses = Prospectus::latest()->get();
        return view('backend.prospectus.index', compact('prospectuses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'nullable|string|max:255',
            'file' => 'required|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);
    
        $file = $request->file('file');
        $fileName = time() . '_' . $file->getClientOriginalName(); // Create unique filename
        $destinationPath = public_path('uploads/prospectuses');
    
        // Create the directory if it doesn't exist
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }
    
        // Move the file to public/uploads/prospectuses
        $file->move($destinationPath, $fileName);
    
        // Save the relative path to DB
        $relativePath = 'public/uploads/prospectuses/' . $fileName;
    
        Prospectus::create([
            'name' => $request->name,
            'file' => $relativePath,
        ]);
    
        return back()->with('success', 'File uploaded successfully.');
    }
    public function destroy($id)
{
    $prospectus = Prospectus::findOrFail($id);

    // Delete the file from the public directory
    if (file_exists(public_path($prospectus->file))) {
        unlink(public_path($prospectus->file));
    }

    $prospectus->delete();

    return back()->with('success', 'File deleted successfully.');
}
    public function indexpublications()
    {
        $prospectuses = Publications::latest()->get();
        return view('backend.publications.index', compact('prospectuses'));
    }

    public function storepublications(Request $request)
    {
        // dd('sdhjsh',$request->all());
        $request->validate([
            'name' => 'nullable|string|max:255',
            'file_path' => 'required|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);
    
        $file = $request->file('file_path');
        $fileName = time() . '_' . $file->getClientOriginalName(); // Create unique filename
        $destinationPath = public_path('uploads/publications');
    
        // Create the directory if it doesn't exist
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }
    
        // Move the file to public/uploads/prospectuses
        $file->move($destinationPath, $fileName);
    
        // Save the relative path to DB
        $relativePath = 'public/uploads/publications/' . $fileName;
    
        Publications::create([
            'name' => $request->name,
            'file_path' => $relativePath,
        ]);
    
        return back()->with('success', 'File uploaded successfully.');
    }
    public function destroypublications($id)
{
    $prospectus = Publications::findOrFail($id);

    // Delete the file from the public directory
    if (file_exists(public_path($prospectus->file_path))) {
        unlink(public_path($prospectus->file_path));
    }

    $prospectus->delete();

    return back()->with('success', 'File deleted successfully.');
}



}
