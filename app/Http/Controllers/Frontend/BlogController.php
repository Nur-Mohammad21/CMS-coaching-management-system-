<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cookie;
use App\Models\Course;
use App\Models\News;
use App\Models\NewsCategory;
use App\Models\NewsComment;
use App\Models\NewsCommentReply;
use App\Models\NewsYoutube;
use App\Services\CricketService;
use App\Services\FootballApiService;
use App\Services\FootballService;
use App\Services\SportmonksService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BlogController extends Controller
{
    protected $cricketService;
    protected $footballService;
    protected $sportmonksService;
    protected $footballApiService;


    public function __construct(CricketService $cricketService, FootballService $footballService, SportmonksService $sportmonksService, FootballApiService $footballApiService)
    {
        $this->cricketService = $cricketService;
        $this->footballService = $footballService;
        $this->sportmonksService = $sportmonksService;
        $this->footballApiService = $footballApiService;
    }

    public function index(Request $request)
    {


        // $data = $this->footballService->getMatchesTest();
        // return response()->json($data);
        // $data = $this->footballApiService->fetchData('livescores');     
        $matches = $this->footballApiService->getLiveMatches();

        $liveScores = $this->cricketService->getLiveScores();

        // dd($liveScores);

        $deviceIdFromCookie = Cookie::get('deviceId');

        // if (!$deviceIdFromCookie) {
        //     // Generate a new unique device_id
        //     $userAgent = $request->header('User-Agent');
        //     $deviceId = substr(md5(uniqid($userAgent, true)), 0, 20);
        
        //     // Store device_id in a cookie (valid for 1 year)
        //     // Cookie::queue('deviceId', $deviceId, 60 * 24 * 365);
        //     Cookie::queue('deviceId', $deviceId, 5);        
        //     // Fetch new live scores
        //     $liveScores = $this->cricketService->getLiveScores();
        
        //     // Store live scores in session
        //     session(['liveScores' => $liveScores]);
        // } else {
        //     // Reuse old live scores from session
        //     $liveScores = session('liveScores', []);
        // }
        
        // dd($liveScores);
      
        $categories = NewsCategory::with(['news' => function ($query) {
            $query->where('status', 1);
        }])->whereHas('news', function ($query) {
            $query->where('status', 1);
        })->get();

        
        // $categories = NewsCategory::with('news')->whereHas('news')->get();
        $courses = Course::orderBy('id', 'desc')->get();

        $categoryWisePosts = NewsCategory::with(['news' => function ($query) {
            $query->where('status', 1);
        }])->whereHas('news', function ($query) {
            $query->where('status', 1);
        })->get();
     
       
        $newsYoutubes = NewsYoutube::with('user')->orderBy('serial', 'ASC')->take(4)->get();

        $latestNews = News::where('status',1)->select('news.*')
            ->join(
                DB::raw('(SELECT category_id, MAX(created_at) as latest_date FROM news GROUP BY category_id) latest_news'),
                function ($join) {
                    $join->on('news.category_id', '=', 'latest_news.category_id')
                        ->on('news.created_at', '=', 'latest_news.latest_date');
                }
            )
            ->with('category')
            ->get();

        // Get one additional news item that is not in the latest news
        $additionalNews = News::where('status',1)->whereNotIn('id', $latestNews->pluck('id'))
            ->latest()
            ->first();

        $posts = News::where('status',1)->orderBy('id', 'DESC')->get();
        $allPosts = News::where('status',1)->where('status',1)->with('category', 'user')->orderBy('id', 'desc')->take(4)->get();
        return view('frontend.blog.home.home', compact('posts','liveScores', 'matches','categoryWisePosts', 'categories', 'newsYoutubes', 'courses', 'latestNews', 'additionalNews', 'allPosts'));
    }


    public function allNews(){
      $posts = News::where('status',1)->orderBy('id','DESC')->get();
        return view('frontend.blog.category.allcategory', compact( 'posts'));
    }

    public function details($slug)
    {
        $post = News::with('category', 'user', 'comments')->where('slug', $slug)->first();
        $post->increment('view_count');

        $relatedPosts = News::with('category', 'user')->where('category_id', $post->category_id)->where('id', '!=', $post->id)->orderBy('id', 'desc')->take(3)->get();
        return view('frontend.blog.details.details', compact('post', 'relatedPosts'));
    }


    public function detailsVideo($slug)
    {
        $post = NewsYoutube::where('slug', $slug)->first();
        $post->increment('view_count');
        //  dd($post);
        return view('frontend.blog.details.detailsvideo', compact('post'));
    }

    public function categoryDetails($slug)
    {
        $category = NewsCategory::where('slug', $slug)->first();
        $posts = News::with('category', 'user')->where('category_id', $category->id)->orderBy('id', 'desc')->paginate(6);
        return view('frontend.blog.category.category', compact('category', 'posts'));
    }

    public function newsComment(Request $request)
    {

        if (Auth::check()) {
            $comment = new NewsComment();
            $comment->user_id = Auth::user()->id;
            $comment->news_id = $request->news_id;
            $comment->name = Auth::user()->name;
            $comment->email = Auth::user()->email;
            $comment->phone = Auth::user()->phone;
            $comment->comment = $request->comment;
            $comment->save();
        } else {
            $comment = new NewsComment();
            $comment->news_id = $request->news_id;
            $comment->name = $request->name;
            $comment->email = $request->email;
            $comment->phone = $request->phone;
            $comment->comment = $request->comment;
            $comment->save();
        }

        return back()->with('success', 'Comment added successfully.');
    }

    public function newsCommentReply(Request $request)
    {
        if (Auth::check()) {

            $reply = new NewsCommentReply();
            $reply->user_id = Auth::user()->id;
            $reply->news_comment_id = $request->news_comment_id;
            $reply->name = Auth::user()->name;
            $reply->email = Auth::user()->email;
            $reply->phone = Auth::user()->phone;
            $reply->reply = $request->reply;
            $reply->save();
        } else {
            $reply = new NewsCommentReply();
            $reply->news_comment_id = $request->news_comment_id;
            $reply->name = $request->name;
            $reply->email = $request->email;
            $reply->phone = $request->phone;
            $reply->reply = $request->reply;
            $reply->save();
        }


        return back()->with('success', 'Reply added successfully.');
    }
}
