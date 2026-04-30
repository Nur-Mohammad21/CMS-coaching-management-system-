<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Complain;
use App\Models\Course;
use App\Repositories\StudentComplainRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class ComplainController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    private $repository;
    public function __construct(StudentComplainRepository $repository)
    {
        $this->repository = $repository;
    }
    public function index()
    {

        $title = "Complain Box";
        $courses = Course::orderby('id', 'desc')->get();
        $course = Course::all();
        // $complains = Complain::with(['user','comments','course'])->orderBy('updated_at', 'DESC')->where('is_delete', 0)->where('course_id',courseId())->get();
        $complains = Complain::latest('updated_at')->with(['user', 'comments', 'course'])
            ->where('is_delete', 0)
            // ->where('course_id', courseId())
            ->get();

          
        return view('backend.admin.pages.complain.index', compact('title', 'course', 'complains', 'courses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = "Create A New Complain";
        $course = Course::findOrFail(courseId());
        return view('backend.admin.pages.complain.create', compact('title', 'course'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'message' => 'max:10000',
        ]);


        Complain::create([
            'user_id' => auth()->id(),
            'course_id' => courseId(),
            'type' => $request->input('type'),
            'slug' => Str::slug($request->input('type')),
            'message' => $request->input('message'),
        ]);

        toast('Complain Created Success...:)', 'success');
        return redirect()->route('admin.complain.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
          
        // $comments = Complain::with(['user', 'comments'])->where('is_delete', 0)->where('id', $id)->where('course_id', courseId())->latest()->paginate(30);
        $comments = Complain::with(['user', 'comments'])->where('is_delete', 0)->where('id', $id)->latest()->paginate(30);


        $title = "Complain Details";
        $course = Course::findOrFail(courseId());
        // $complain = Complain::with(['user', 'comments', 'course'])->where('is_delete', 0)->where('course_id', courseId())->findOrFail($id);
        $complain = Complain::with(['user', 'comments', 'course'])->where('is_delete', 0)->findOrFail($id);
      
        // $complains = Complain::with(['user', 'comments'])->where('is_delete', 0)->where('id', $id)->where('course_id', courseId())->first();
        $complains = Complain::with(['user', 'comments'])->where('is_delete', 0)->where('id', $id)->first();
        $complain->is_read = 1;
        $complain->timestamps = false;
        $complain->save();

        return view('backend.admin.pages.complain.show', compact('title', 'course', 'complains'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $title = "Edit Complain";
        $course = Course::findOrFail(courseId());
        $complain = Complain::findOrFail($id);
        return view('backend.admin.pages.complain.edit', compact('title', 'course', 'complain'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // dd('sss');
        $complain = Complain::findOrFail($id);
        //$complain->delete();
        $complain->update([
            'is_delete' => 1,
        ]);

        toast('Complain Delete Successfully', 'success');
        return back();
    }

    public function complanDelete(string $id)
    {

        $complain = Complain::findOrFail($id);
        //$complain->delete();
        $complain->update([
            'is_delete' => 1,
        ]);

        toast('Complain Delete Successfully', 'success');
        return back();
    }


    public function courseComplain($id)
    {
        $title = "Complain Box";
        $courses = Course::orderby('id', 'desc')->get();
        $courseInfo = Course::findOrFail($id);
        $course = Course::findOrFail(courseId());
        $complains = Complain::with(['user', 'comments'])->where('is_delete', 0)->where('course_id', $id)->latest()->paginate(30);
        //$coursecomplains = Complain::with(['user','comments'])->where('course_id',courseId())->latest()->paginate(30);

        return view('backend.admin.pages.complain.index', compact('title', 'course', 'complains', 'courses', 'courseInfo'));
    }

    public function fileUpload(Request $request)
    {

        if ($request->hasFile('file')) {
            // Store the uploaded image
            $image = $request->file;

            // unlink(base_path('public/img/' . '1803921392386931.jpg'));

            // dd(Session::get('imageLinkSession'));


            $manager = new ImageManager(new Driver());
            $nameGen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img = $img->resize(null, null);


            $imagePathLink = Session::get('adminImageLinkSession');

            if ($imagePathLink != null) {

                unlink(base_path('public/img/' . $imagePathLink));

                Session::forget('adminImageLinkSession');
            }

            $img->toJpeg(20)->save(base_path('public/img/' . $nameGen));

            Session::put('adminImageLinkSession', $nameGen);

            $uploadedFile = $request->file('file');

            // dd($uploadedFile);

            // $temporaryPath = $uploadedFile->store('temp', 'public');
            // dd(Session::get('imageLinkSession'));

            return response()->json($nameGen);


            // dd($img,$imagePath);

            // if ($oldImage) {
            //     Storage::disk('my_files')->delete($oldImage);
            // }

            // Open the uploaded image

        }
    }

    public function complainCommentRefresh(Request $request)
    {

        $title = "Video By All Chapters";

        $comments = null;
        // $comments = Complain::with(['user', 'comments'])->orderBy('id', 'DESC')->where('is_delete', 0)->where('course_id', courseId())->where('id', $request->id)->latest()->paginate(30);
        $comments = Complain::with(['user', 'comments'])->orderBy('id', 'DESC')->where('is_delete', 0)->where('id', $request->id)->latest()->paginate(30);

        $data = $this->repository->adminComplain($comments);

        return response()->json($data);
    }


    public function commentReplayUpdate(Request $request)
    {


        if ($request->hasFile('image')) {
            // Store the uploaded image
            $image = $request->image;
            $manager = new ImageManager(new Driver());
            $nameGen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img = $img->resize(null, null);
            $img->toJpeg(20)->save(base_path('public/img/' . $nameGen));
        }

        $updateComments = Comment::where('id', $request->commentId)->first();

        if ($request->message) {

            $updateComments->message = $request->message;
        }

        if ($request->hasFile('image')) {

            if ($updateComments->image) {
                unlink('img/' . $updateComments->image);
            }
            $updateComments->image = isset($nameGen) ? $nameGen : NULL;
        }

        $updateComments->save();

        $comments = null;
        // $comments = Complain::with(['user', 'comments'])->orderBy('id', 'DESC')->where('is_delete', 0)->where('course_id', courseId())->where('id', $request->id)->latest()->paginate(30);
        $comments = Complain::with(['user', 'comments'])->orderBy('id', 'DESC')->where('is_delete', 0)->where('id', $request->id)->latest()->paginate(30);
        $data = $this->repository->adminComplain($comments);
        return response()->json($data);
    }



    public function complainReplayUpdate(Request $request)
    {

        //  dd($request->all());
        if ($request->hasFile('image')) {
            // Store the uploaded image
            $image = $request->image;
            $manager = new ImageManager(new Driver());
            $nameGen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img = $img->resize(null, null);
            $img->toJpeg(20)->save(base_path('public/img/' . $nameGen));
        }

        $updateComments = Complain::where('id', $request->commentId)->first();
        if ($request->message) {

            $updateComments->message = $request->message;
        }

        if ($request->hasFile('image')) {

            if ($updateComments->image) {
                unlink('img/' . $updateComments->image);
            }
            $updateComments->image = isset($nameGen) ? $nameGen : NULL;
        }

        $updateComments->save();

        $comments = null;
        // $comments = Complain::with(['user', 'comments'])->orderBy('id', 'DESC')->where('is_delete', 0)->where('course_id', courseId())->where('id', $request->id)->latest()->paginate(30);
        $comments = Complain::with(['user', 'comments'])->orderBy('id', 'DESC')->where('is_delete', 0)->where('id', $request->id)->latest()->paginate(30);

        $data = $this->repository->adminComplain($comments);

        return response()->json($data);
    }


    public function commentsCommentDelete($complainId, $videoId)
    {



        $comment = Comment::findOrFail($complainId);

        $subCommentChecks = Comment::where('commentable_id', $comment->id)->get();

        if ($subCommentChecks) {
            foreach ($subCommentChecks as $key => $subCommentCheck) {

                $chieldCommentChecks = Comment::where('comment_id', $subCommentCheck->id)->get();

                if ($chieldCommentChecks) {

                    foreach ($chieldCommentChecks as $key => $chieldCommentCheck) {

                        if (isset($chieldCommentChecks) && isset($chieldCommentChecks->image)) {

                            $imagePathReply = public_path('img/' . $chieldCommentChecks->image);

                            if (file_exists($imagePathReply)) {

                                unlink($imagePathReply);
                            }
                        }
                        $chieldCommentCheck->delete();
                    }
                }

                if (isset($subCommentCheck) && isset($subCommentCheck->image)) {

                    $imagePathReplyData = public_path('img/' . $subCommentCheck->image);
                    if (file_exists($imagePathReplyData)) {
                        unlink($imagePathReplyData);
                    }
                }
                $subCommentCheck->delete();
            }
        }

        if (isset($comment) && isset($comment->image)) {

            $imagePath = public_path('img/' . $comment->image);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
        $comment->delete();

        $comments = null;
        // $comments = Complain::with(['user', 'comments'])->orderBy('id', 'DESC')->where('is_delete', 0)->where('course_id', courseId())->where('id', $videoId)->latest()->paginate(30);
        $comments = Complain::with(['user', 'comments'])->orderBy('id', 'DESC')->where('is_delete', 0)->where('id', $videoId)->latest()->paginate(30);

        $data = $this->repository->adminComplain($comments);

        return response()->json($data);
    }


    public function complainCommentDelete($complainId, $videoId)
    {


        $comment = Complain::findOrFail($complainId);

        $subCommentChecks = Comment::where('commentable_id', $comment->id)->get();

        if ($subCommentChecks) {
            foreach ($subCommentChecks as $key => $subCommentCheck) {

                $chieldCommentChecks = Comment::where('comment_id', $subCommentCheck->id)->get();

                if ($chieldCommentChecks) {

                    foreach ($chieldCommentChecks as $key => $chieldCommentCheck) {

                        if (isset($chieldCommentChecks) && isset($chieldCommentChecks->image)) {

                            $imagePathReply = public_path('img/' . $chieldCommentChecks->image);

                            if (file_exists($imagePathReply)) {

                                unlink($imagePathReply);
                            }
                        }
                        $chieldCommentCheck->delete();
                    }
                }

                if (isset($subCommentCheck) && isset($subCommentCheck->image)) {

                    $imagePathReplyData = public_path('img/' . $subCommentCheck->image);
                    if (file_exists($imagePathReplyData)) {
                        unlink($imagePathReplyData);
                    }
                }
                $subCommentCheck->delete();
            }
        }

        if (isset($comment) && isset($comment->image)) {

            $imagePath = public_path('img/' . $comment->image);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
        $comment->delete();

        $comments = null;
        // $comments = Complain::with(['user', 'comments'])->orderBy('id', 'DESC')->where('is_delete', 0)->where('course_id', courseId())->where('id', $videoId)->latest()->paginate(30);
        $comments = Complain::with(['user', 'comments'])->orderBy('id', 'DESC')->where('is_delete', 0)->where('id', $videoId)->latest()->paginate(30);

        $data = $this->repository->adminComplain($comments);

        return response()->json($data);
    }
}
