@extends('backend.admin.layouts.app')
@section('title',$title)
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card bg-dark text-white border shadow text-center">
                    <div class="card-body">
                        <h1>{{ $title }}</h1>
                        Exam name : {{ $exam->name ?? "" }}
                    </div>
                </div>
            </div>
        </div>
     <div class="card">
         <div class="card-header">
             <div class="row">
                 <div class="col-md-12">
                     <h4 class="d-inline-block">Total Questions - {{ $exam->questions->count() }}</h4>
                     <a href="{{ route('admin.teacher_exam.question-create',$exam->id) }}" class="btn btn-primary btn-sm float-end">Add Question</a>
                     <a href="{{ route('admin.teacher_exam.teacher-exam.index') }}" class="btn btn-danger btn-sm float-end">Go Back</a>
                 </div>
             </div>
         </div>
         <div class="card-body">
            <form action="{{ route('admin.exam.question-update-final') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('post')
             <div class="row">
                 <div class="col-md-10 mx-auto">
                     @foreach($exam->questions as $question)
                         <input type="hidden" name="exam_id" value="{{ $exam->id }}">
                         <div class="card mb-2">
                             <div class="card-body">
                                 <div class="">
                                     @if(!empty($question->question))
                                     <h4 class="font-bold fw-bold text-editor-image d-inline-block">Q{{ $loop->iteration }}. {!! $question->question ?? '' !!}</h4>
                                     @else
                                         <h4 class="font-bold fw-bold text-editor-image d-inline-block">Q{{ $loop->iteration }} . </h4>
                                     @endif
                                     <a onclick="deleteData({{ $question->id }})" class="btn btn-sm btn-danger float-end">Delete</a>
                                     <form action="{{ route('admin.exam.question-delete',$question->id) }}" class="d-none" method="post" id="delete-form-{{ $question->id }}">@csrf @method('DELETE')</form>
                                   
                                     {{-- <a href="" onclick="deleteData({{ $exam->id }})" class="btn btn-sm btn-danger">Delete</a>
                                     <form action="{{ route('admin.exam.exam.destroy',$exam->id) }}" class="d-none" method="post" id="delete-form-{{$exam->id}}">@csrf @method('DELETE')</form> --}}




                                  


                                     <a href="{{ route('admin.exam.question-edit',[$exam->id,$question->id]) }}" class="btn btn-sm btn-primary float-end">Edit</a>

                                 </div>
                                 @if(!empty($question->question_image))
                                    <div class="mb-2">
                                        <img class="img-fluid" src="{{ asset($question->question_image) }}" alt="">
                                    </div>
                                 @endif

                                 <div style="margin-left: 25px;">
                                     @if($question->options)
                                         @foreach(json_decode($question->options ?? []) as $key => $options)
                                             <div class="form-check mb-2">
                                                 <input class="form-check-input border border-dark"
                                                        type="radio"
                                                        name="{{$question->id}}[std_given_answer]"
                                                        value="{{ $key }}"
                                                        {{ $key == $question->answer ? 'checked' : '' }}
                                                        id="answer-label-{{$question->id}}-{{$key}}">
                                                 <label style="cursor: pointer;"
                                                        class="form-check-label"
                                                        for="answer-label-{{$question->id}}-{{$key}}">{{ $options ?? '' }}</label>
                                             </div>
                                         @endforeach
                                     @endif
                                 </div>

                                 <div class="">
                                     @if(!empty($question->explanation))
                                         <h4 class="font-bold fw-bold text-editor-image d-inline-block">{!! $question->explanation ?? '' !!}</h4>
                                     @endif
                                 </div>
                                 @if(!empty($question->explanation_image))
                                     <div class="mb-2">
                                         <img class="img-fluid" src="{{ asset($question->explanation_image) }}" alt="">
                                     </div>
                                 @endif
                             </div>
                         </div>
                     @endforeach
                     <button class="btn btn-primary btn-block text-center">Update</button>
                 </div>
             </div>
            </form>
         </div>
     </div>

    </div>

@endsection
