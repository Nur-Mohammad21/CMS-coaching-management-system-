@extends('frontend.v2.pages.student.layout.student_layout')
@section('style')
    <style>
        .scrollBar{
            height: 100vh;
            overflow-x: hidden;
            overflow-y: scroll;
        }
    </style>
@endsection
@section('student_content')
    @include('frontend.v2.components.student.post.newsfeed_top_bar')
    <section>
        <div class="scrollBar">
            <div class="row mx-auto">
                @foreach($posts as $key => $post)
                    <div class="col-md-7 mb-2 mx-auto">
                    <div class="card">
                        <div class="d-flex justify-content-between align-items-center px-2 py-1">
                            <div class="d-flex align-items-center gap-3">
                                <div class="" style="width: 30px;height: 30px;overflow: hidden;border-radius: 50px;">
                                    <img style="width: 100%;height: 100%;" src="{{ asset($post->user->image) }}" alt="">
                                </div>
                                <div class="">
                                    <p class="m-0 p-0 fw-bold">{{ $post->user->name }}</p>
                                    <p class="m-0 p-0 fw-bold">{{ $post->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            <div class="">
                                @if($post->user_id == auth()->id())
                                    <a href="{{ route('student.post.edit',$post->id) }}" class="btn btn-primary btn-sm">edit</a>
                                @endif
                            </div>
                        </div>
                        <div class="">
                            <div class="px-2">
                                @if($post->description)
                                    <p class="p-0">{{ $post->description }}</p>
                                @endif
                            </div>
                            @if($post->image)
                                <img class="img-fluid" src="{{ asset($post->image) }}" alt="">
                            @endif
                        </div>
                        <div class="card mb-0">
                            <div class="card-header" id="heading{{$key}}">
                                <h5 class="m-0">
                                    <a class="custom-accordion-title collapsed d-block py-1"
                                       data-bs-toggle="collapse" href="#collapse{{$key}}"
                                       aria-expanded="false" aria-controls="collapse{{$key}}">
                                        {{ $post->comments->count() }} {{$post->comments->count() > 1 ? 'Comments' : 'Comment'}} <i
                                            class="mdi mdi-chevron-down accordion-arrow"></i>
                                    </a>
                                </h5>
                            </div>
                            <div id="collapse{{$key}}" class="collapse"
                                 aria-labelledby="heading{{$key}}"
                                 data-bs-parent="#custom-accordion-one">
                                <div class="card-body">
                                    <div class="comment">
                                        @include("frontend.v2.pages.student.layout.display_comment", ['comments' => $post->comments])
                                        <form action="{{ route('student.post-comment-store') }}" method="post" class="px-2 py-1" enctype="multipart/form-data">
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
                                            @include('backend.admin.components.form_element.input',['type'=>'hidden','name'=>'commentable_id','value'=>$post->id])
                                            <input type="file" id="commentImage" name="image" class="d-none form-control mb-3">
                                        </form>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                    <div class="modal fade" id="videoCommentReplay" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-body">
                                    <form action="{{ route('student.post-replay-store') }}" enctype="multipart/form-data" method="post" class="px-2 py-1" id="replayCommentForm">
                                        @csrf
                                        <input type="hidden" id="commentId" name="commentId" value="">
                                        <input type="hidden" name="blogId" value="{{ $post->id }}">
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
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </section>
@endsection
@section('script')
    <script>
        function postCommentReplay(id){
            $("#videoCommentReplay").modal('show')

            $("#commentId").val(id);
            $("#replayCommentForm").removeClass('d-none');
        }
        tippy(".post-comment",{content:"Comments",theme:"light",animation:"scale"});
    </script>
@endsection


{{--<div class="row">--}}
{{--    @forelse($posts as $post)--}}
{{--        @include('frontend.v2.components.student.post.post_card')--}}
{{--    @empty--}}
{{--        <div class="row">--}}
{{--            <div class="col-md-12 mt-5">--}}
{{--                <h1 class="text-center">No Post Found</h1>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    @endforelse--}}
{{--</div>--}}
