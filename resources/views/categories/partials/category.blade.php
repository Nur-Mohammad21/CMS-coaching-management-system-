<?php $i=2;  ?>
@foreach ($data->children as $dataComment)
  <p class="d-none"> {{ $i++ }}</p>
<div class="ms-{{ $i }} comment-reply">

    {{-- {{  dd($data) }} --}}
    <div class="d-flex justify-content-between align-items-center">

        <div class="d-flex gap-5">
            <div class="d-inline-block"
                style="width: 40px;height: 40px;overflow: hidden;border-radius:50px;margin-bottom: 3px;">
                <img class="w-100 h-100" src="{{ asset($data?->user?->image ?? '') }}"
                    alt="">
            </div>
            <div class="">
                <h6 class="m-0 p-0">{{ $data?->user?->name ?? '' }}</h6>
                <p class="m-0 p-0"> {{ $data->created_at->diffForHumans() }}</p>
            </div>
        </div>
        <div class="" style="cursor: pointer;">
            <h4 class="" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="mdi mdi-dots-vertical" style="font-size: 23px;"></i>
            </h4>
            <div class="dropdown ms-auto">
                <ul class="dropdown-menu">
                    <li>
                        <a href="">
                            <span class="dropdown-item" style="cursor: pointer;">
                                <i class="mdi mdi-book-edit"></i> Edit
                            </span>
                        </a>
                    </li>
                    <li>
                        <span class="dropdown-item" style="cursor: pointer;">
                            <a href="javascript:void(0)"
                                onclick="event.preventDefault();document.getElementById('deleteForm').submit();">
                                <form action="" id="deleteForm" method="post"
                                    class="sr-only">
                                    <input type="hidden" name="_token"
                                        value="zTHMA2STRlSnoRnRAeHQEF18t3Y8c1UtMBXD8fsM">
                                    <input type="hidden" name="_method" value="DELETE">
                                </form>
                                <i class="mdi mdi-trash-can"></i> Delete
                            </a>
                        </span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <hr />

    <div class="">
        <div style="text-align: center !important;">
            <img class="img-fluid img-respon" src="{{ asset($dataComment->image ?? '') }}"
                alt="" style="width: 80%; border-radius: 5%;">
        </div>
        <p class="post-message p-3 justify-content-around rounded mt-2"
            style="background: rgb(238, 236, 236); display: inline-block;">
            {{ $dataComment->message ?? '' }}
        </p>

    </div>

    <div class="">
        <div class="">

            <p class="m-0 p-0 text-center" style="color: #050505;">
                <a href="#" class="text-muted"
                    onclick="showReplyForm('replyOnForm{{ $dataComment->id }}')">VEReply</a>
            </p>
        </div>
    </div>

    <div id="replyOnForm{{ $dataComment->id }}" style="display: none;"
        class="p-2 bg-white mb-2" style="scroll-margin-top: 100px;" id="createPost">

        <form id="complaint-on-reply"
            action="{{ route('student.complain-replay-store') }}" method="post"
            enctype="multipart/form-data">
            @csrf
            <div class="">
                <textarea name="message" class="form-control " id=""></textarea>
            </div>
            <div class="my-2">
                <label for="imageReply">
                    <div id="imageContainerComplainReply"
                        style="width: 100px; height: auto;">

                    </div>
                    <i class="mdi mdi-image mdi-24px"></i>
                    <input type="file" id="imageReply" name="image"
                        class="hidden sr-only imageInputComplainReply" hidden>
                </label>
                <input type="hidden" id="commentId" name="commentId"
                    value="{{ $dataComment->id ?? '' }}">
                <input type="hidden" name="commentable_id"
                    value="{{ $complain->id ?? '' }}">
                <button type="submit"
                    class="btn btn-primary btn-sm float-end">Post</button>
            </div>

            <div style="text-align: right !important;">
                <img id="loading-on-reply" src="{{ asset('img/VAyR.gif') }}"
                    alt="" style="height: 40px; width: 40px; display: none;">
            </div>
        </form>
    </div>
</div>


@if ($data->children->isNotEmpty())
@foreach ($data->children as $dataComment)
@include('categories.partials.category', ['data' => $dataComment])
@endforeach

@endif



@endforeach