<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\FreeClass;
use App\Models\FreeVideo;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FreeClassController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Free Class';
        $freeClasses = FreeClass::with('video')->orderBy('serial','ASC')->get();
    //    dd( $freeClasses);
        return view('backend.admin.pages.freeclass.index',compact('title','freeClasses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = 'Create Free Class';
        return view('backend.admin.pages.freeclass.create',compact('title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $names =  $request->input('names');
        foreach ($names as $key => $name) {

        if (!empty($request->input('is_frees')[$key])){
            $is_free = 1;
        }else{
            $is_free = 0;
        }

        FreeClass::create([
               'user_id'=>auth()->id(),
               'course_id'=>courseId(),
               'name'=>$request->input('names')[$key],
               'slug'=>Str::slug($request->input('names')[$key]),
               'serial'=>$request->input('serials')[$key],
               'is_free'=>$is_free,
           ]);
        }

        toast('Chapter Created','success');
        return redirect()->route('admin.freeclass.index');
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
        // dd($id);
        $title = 'Create Free Class';
        $freeClass = FreeClass::findOrFail($id);
        return view('backend.admin.pages.freeclass.edit',compact('title','freeClass'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $chapter = FreeClass::findOrFail($id);
        $chapter->update([
            'name'=>$request->input('name'),
            'slug'=>Str::slug($request->input('name')),
            'serial'=>$request->input('serial')
        ]);
        toast('Video Updated','success');
        return redirect()->route('admin.freeclass.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        FreeClass::findOrFail($id)->delete();
        return redirect()->back();
    }


    public function freeclassVideo($id)
    {
    //    dd($id);
        $title = "Add Free Class Videos";
     
        $chapter = FreeClass::findOrFail($id,['id','name']);
        $videos = FreeVideo::where('free_class_id',$chapter->id)->get();
        return view('backend.admin.pages.freevideo.index',compact('title','chapter','videos'));
    }


    public function freeVideoCreate($id)
    {
        if (invalidPermission('Edit.Course')){
            return redirect()->back();
        }
        $title = "Create Free Videos";
        $chapter = FreeClass::findOrFail($id,['id','name']);
        return view('backend.admin.pages.freevideo.create',compact('title','chapter'));

    }


    public function freeVideoStore(Request $request){
        if (invalidPermission('Edit.Course')){
            return redirect()->back();
        }
        
        $serials =  $request->input('serials');
        foreach ($serials as $key => $serial) {
            if (!empty($request->input('is_frees')[$key])){
                $is_free = 1;
            }else{
                $is_free = 0;
            }

            FreeVideo::create([
                'free_class_id'=>$request->input('chapter_id'),
                'title'=>$request->input('titles')[$key],
                'slug'=>Str::slug($request->input('titles')[$key]),
                'link'=>$request->input('links')[$key],
                'is_free'=>$is_free,
                'serial'=>$request->input('serials')[$key],
                'duration'=>$request->input('durations')[$key],
            ]);
        }

        toast('Video Create Successfully...','success');
        return redirect()->route('admin.freeclass.index',$request->input('chapter_id'));
    }

    public function freeVideoEdit($id){

        $title = 'Free Video Edit';
        $editFreeVideo = FreeVideo::findOrFail($id);
        return view('backend.admin.pages.freevideo.edit',compact('title','editFreeVideo'));
    }

    public function freeVideoUpdate(Request $request){

        $editFreeVideo = FreeVideo::findOrFail($request->videoId);
        $editFreeVideo->serial = $request->serial;
        $editFreeVideo->title = $request->title;
        $editFreeVideo->link = $request->link;
        $editFreeVideo->duration = $request->duration;
        $editFreeVideo->save();
        toast('Video Update Successfully...','success');
        return redirect()->route('admin.freeclass.video',$editFreeVideo->free_class_id);
    }

    public function freeVideoDelete($id){
        $editFreeVideo = FreeVideo::findOrFail($id)->delete();
        toast('Video Deleted Successfully...','success');
        return redirect()->back();
    }

    public function adminVideoShowAjax(Request $request){

        $videoLink = Video::where('id',$request->videoId)->first();

        $data = ' <media-player title="Sprite Fight" src="youtube/'. $videoLink->link .'">
               <media-provider></media-provider>
               <media-plyr-layout></media-plyr-layout>
              </media-player>';

       return response()->json($data);

    }
}
