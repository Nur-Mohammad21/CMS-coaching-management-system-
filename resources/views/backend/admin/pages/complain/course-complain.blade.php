@extends('backend.admin.layouts.app')
@section('title',$title)
@section('style')
    <style>
        .video-container {
            position: relative;
            padding-bottom: 56.25%;
            /* 16:9 aspect ratio */
            height: 0;
            overflow: hidden;
        }

        .video-container iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }
    </style>
@endsection
@section('content')
    <div class="px-2">
        <div class="row">
            <div class="col-md-4 bg-light">
                <div class="">
                    <div class="row">
                        @foreach($courses as $course)
                            <div class="col-md-12 mb-2">
                                <div class="px-3 py-1 bg-primary text-white mb-2">
                                    <a style="color: #fff" href="{{ route('admin.single-course-complain',$course->id) }}">{{ $course->title ?? ''}}</a>
                                </div>
                                {{--<div class="px-4">
                                    @foreach($course->videos as $video)
                                        @if($video->adminSeeComments->count() > 0)
                                            <a href="{{ route('admin.single-video-comment',$video->id) }}">
                                                <p class="fw-bolder p-1 mb-2 text-white rounded bg-{{ $video->id == isset($playVideo->id) ? 'success':'primary' }}"><i class="mdi mdi-play"></i> {{ $video->title ?? " " }} &nbsp;&nbsp; {{ $video->comments->count()  }} Comments Here</p>
                                            </a>
                                        @endif
                                    @endforeach
                                </div>--}}
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                 @if(isset($courseInfo->id))
                <div class="col-md-12">
                    <div class="card border border-dark shadow">
                        <div class="card-header bg-dark text-white">
                             Course Name: 
                            
                             {{ $courseInfo->title ?? ''}}           
                            
                            
                        </div>
                    </div> 
                </div> 
                @endif                   
            @if($complains->count() > 0)
                    @foreach($complains as $key => $complain)
                            <div class="col-md-12 h-100">
                                <div class="card border border-dark shadow h-100">
                                    <div class="card-header bg-dark text-white">
                                        <a @can('Complain.Show') href="{{ route('admin.complain.show',$complain->id) }}" @endcan>
                                            <h4 class="d-inline-block float-start text-white">{{ $complain->type ?? '' }}</h4>
                                        </a>

                                        @can('Complain.Delete')
                                            <a href="Javascript:void(0)" onclick="deleteData({{ $complain->id }})" class="btn btn-danger btn-sm float-end"> <i class="mdi mdi-trash-can"> </i></a>
                                            <form action="{{ route('admin.complain.destroy',$complain->id) }}" id="delete-form-{{$complain->id}}" class="d-none" method="post">@csrf @method('DELETE')</form>
                                        @endcan
                                            {{--                                            @if($complain->user->id == auth()->id() || auth()->user()->type == 'super_admin')--}}
                                    </div>
                                    <div class="card-body">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="" style="width: 35px;height: 35px;overflow:hidden;border-radius: 50px;">
                                                <img style="width: 100%;height: 100%;" src="{{ $complain?->user?->image ? asset($complain?->user?->image) : defaultImage() }}" alt="">
                                            </div>
                                            <div class="">
                                                <p class="m-0 p-0 fw-bold text-dark">Created By : {{ $complain?->user?->name ?? ''}}</p>
                                                <p class="m-0 p-0 fw-bold text-dark">Create Time : {{ $complain->created_at->diffForHumans() }}</p>
                                            </div>
                                        </div>
                                        <hr/>
                                        <p class="fw-bold">{{ \Illuminate\Support\Str::limit($complain->message,100) ?? '' }}</p>
                                    </div>
                                    <div class="card-footer">
                                        <div class="card mb-0">
                                            <div class="card-header" id="heading{{$key}}">
                                                <h5 class="m-0">
                                                    <a class="custom-accordion-title collapsed d-block py-1"
                                                       data-bs-toggle="collapse" href="#collapse{{$key}}"
                                                       aria-expanded="false" aria-controls="collapse{{$key}}">
                                                        {{ $complain->comments->count() }} {{$complain->comments->count() > 1 ? 'Comments' : 'Comment'}} <i
                                                            class="mdi mdi-chevron-down accordion-arrow"></i>
                                                    </a>
                                                </h5>
                                            </div>
                                            <div id="collapse{{$key}}" class="collapse"
                                                 aria-labelledby="heading{{$key}}"
                                                 data-bs-parent="#custom-accordion-one">
                                                <div class="card-body">
                                                    <div class="comment">
                                                        @include("backend.admin.components.module.comment.display_comment", ['comments' => $complain->comments])
                                                        <form action="{{ route('admin.complain-comment-store') }}" method="post" class="px-2 py-1" enctype="multipart/form-data">
                                                            @csrf
                                                            <div class="input-group flex-nowrap">
                                                                <label for="commentImage" class="input-group-text" id="basic-addon1">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 20px;height: 20px;">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                                                                    </svg>
                                                                </label>
                                                                <textarea name="message" class="form-control" rows="1" placeholder="comment..."></textarea>
                                                                <button type="submit" class="input-group-text" id="basic-addon2">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 20px;height: 20px;">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" />
                                                                    </svg>
                                                                </button>
                                                            </div>
                                                            @include('backend.admin.components.form_element.input',['type'=>'hidden','name'=>'commentable_id','value'=>$complain->id])
                                                            <input type="file" id="commentImage" name="image" class="d-none form-control mb-3">
                                                        </form>
                                                        @section('modal')
                                                            <div class="modal fade" id="adminReplayComment" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                                                                <div class="modal-dialog modal-lg">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h4 class="modal-title" id="myLargeModalLabel">Comment Reply</h4>
                                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            <form action="{{ route('admin.complain-replay-store') }}" enctype="multipart/form-data" method="post" class="px-2 py-1" id="replayCommentForm">
                                                                                @csrf
                                                                                <input type="hidden" id="commentId" name="commentId" value="">
                                                                                <input type="hidden" name="blogId" value="{{ $complain->id }}">
                                                                                <input type="file" id="replayImage" class="d-none" name="image">
                                                                                <div class="input-group flex-nowrap">
                                                                                    <label for="replayImage" class="input-group-text" id="basic-addon1">
                                                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 20px;height: 20px;">
                                                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                                                                                        </svg>
                                                                                    </label>
                                                                                    <textarea name="message" class="form-control" rows="1" placeholder="reply..."></textarea>
                                                                                    <button type="submit" class="input-group-text" id="basic-addon2">
                                                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 20px;height: 20px;">
                                                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" />
                                                                                        </svg>
                                                                                    </button>
                                                                                </div>
                                                                            </form>
                                                                        </div>
                                                                    </div><!-- /.modal-content -->
                                                                </div><!-- /.modal-dialog -->
                                                            </div><!-- /.modal -->
                                                        @endsection
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        @else
                    <h1 class="text-center mt-5">No Complains Found</h1>
                @endif            
                
            </div>
        </div>
        
    </div>
@endsection
@section('script')
    <script>
        function adminReplayComment(id){
            $("#adminReplayComment").modal('show')

            $("#commentId").val(id);
            $("#replayCommentForm").removeClass('d-none');
        }
    </script>
@endsection
