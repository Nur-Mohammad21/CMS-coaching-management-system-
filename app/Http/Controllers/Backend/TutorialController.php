<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Tutorial;
use Illuminate\Http\Request;

class TutorialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = "All Tutorial";
        $tutorials = Tutorial::orderBy('serial','ASC')->get();
        return view('backend.admin.pages.tutorial.index',compact('title','tutorials'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = "Create Tutorial";
        return view('backend.admin.pages.tutorial.create',compact('title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $this->validate($request,[
            'serial'=>'required',
            'title'=>'required',
            'video'=>'required'
        ]);
        Tutorial::create ($data);
        toast('Tutorial Created','success');
        return redirect()->route('admin.tutorial.index');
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
        $title = "Edit Tutorial";
        $tutorial = Tutorial::findOrFail($id);
        return view('backend.admin.pages.tutorial.edit',compact('title','tutorial'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {   
        $data = $this->validate($request,[
            'serial'=>'required',
            'title'=>'required',
            'video'=>'required'
        ]);
        Tutorial::findOrFail($id)->update($data);

        toast('Tutorial Updated','success');
        return redirect()->route('admin.tutorial.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Tutorial::findOrFail($id)->delete();

        toast('Tutorial Delete Successfully');
        return back();
    }
}
