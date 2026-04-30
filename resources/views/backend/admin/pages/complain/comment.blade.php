<!-- resources/views/comments/comment.blade.php -->





@foreach ($comments as $comment)
    <p class="d-none">{{ $i++ }} {{ $j++ }}</p>

    {{-- {{  $comment->id }} --}}
    <p class="d-none">{{ $i }}</p>
    {{-- {{ dd($comment) }} --}}

    <div
        class="ms-4 mb-1 position-relative {{ $comment->commentable_id == null ? 'replay-comment-border' : '' }} ms-{{ $j }}">
        <div class="row">
            <div class="col-1" style="padding: 10px;">
                <div class="d-inline-block"
                    style="width: 40px;height: 40px;overflow: hidden;border-radius:50px; margin-right: 10px !important;">
                    <img class="w-100 h-100" src="{{ asset($comment->user->image ?? '') }}" alt=""> &nbsp;
                </div>
            </div>
            <div class="col-8">
                <div class="post-message p-2 justify-content-around rounded"
                    style="background: rgb(238, 236, 236); display: inline-block; border-radius: 15px !important;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex gap-1">
                            <p class="m-0 p-0 fw-bold">
                                {{ $comment->user->name ?? '' }}</p>
                        </div>
                    </div>


                    <p style="text-align: justify; font-family: sans-serif !important; margin: 0 auto !important;">
                        {{ $comment->message ?? '' }}</p>

                </div>
                @if ($comment->image)
                    <div>
                        <img style="height: 250px; width: auto; border-radius: 5% !important;" class="img img-fluid"
                            src="{{ asset($comment->image ?? '') }}" alt="">
                    </div>
                @endif
                <div class="d-flex" style="text-align: center;">
                    <p>12m</p>
                    &nbsp; &nbsp; &nbsp;<p><a href="#" class="text-muted"
                            onclick="showReplyForm('replyForm{{ $j }}')">kReply</a></p>
                </div>
            </div>
           
            <div class="col-1">
                <div class="" style="cursor: pointer;">
                    <h4 class="" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="mdi mdi-dots-vertical" style="font-size: 23px;"></i>
                    </h4>
                    <div class="dropdown ms-auto">
                        <ul class="dropdown-menu">
                            <li>
                                <a href="#" onclick="showReplyFormEdit('{{ $comment->id }}')">
                                    <span class="dropdown-item editConnemts" style="cursor: pointer;">
                                        <i class="mdi mdi-book-edit"></i> Edit
                                    </span>
                                </a>
                            </li>
                            <li>
                                <span class="dropdown-item" style="cursor: pointer;">
                                    <a href="javascript:void(0)"
                                        onclick="event.preventDefault();document.getElementById('deleteForm').submit();">

                                        <i class="mdi mdi-trash-can"></i> Delete
                                    </a>
                                </span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div id="replyForm{{ $j }}" style="display: none;" class="p-2 bg-white mb-2"
            style="scroll-margin-top: 100px;">
            <form id="complaint-on-reply" action="{{ route('admin.complain-replay-store') }}" method="post"
                enctype="multipart/form-data">
                @csrf
                <div class="">
                    <textarea name="message" class="form-control " id=""></textarea>
                </div>
                <div class="my-2">
                    <label for="imageReply{{ $i }}">
                        <div id="imageContainerComplainReply{{ $i }}" style="width: 100px; height: auto;">
                        </div>
                        <i class="mdi mdi-image mdi-24px"></i>
                        <input type="file" id="imageReply{{ $i }}" name="image"
                            class="hidden sr-only imageInputComplainReply{{ $i }}" hidden>
                    </label>
                    <input type="hidden" name="user_id" value="{{ $comment->user->id }}">
                     <input type="hidden" id="commentId" name="commentId" value="{{ $comment->id ?? '' }}"> 
                    {{-- <input type="hidden" name="commentable_id" value="{{ $complain->id ?? '' }}"> --}}
                    <button type="submit" class="btn btn-primary btn-sm float-end">aPost</button>
                </div>

                <div style="text-align: right !important;">
                    <img id="loading-on-reply" src="{{ asset('img/VAyR.gif') }}" alt=""
                        style="height: 40px; width: 40px; display: none;">
                </div>
            </form>
        </div>
        {{-- @include('frontend.v2.pages.student.complain.comment', ['comments' => $comment->replayComments]) --}}
        @include('backend.admin.pages.complain.comment', ['comments' => $comment->replayComments])

    </div>
@endforeach
