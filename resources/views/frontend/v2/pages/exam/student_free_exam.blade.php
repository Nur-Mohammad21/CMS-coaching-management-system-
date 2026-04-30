@extends('frontend.v2.layout.app')
@section('title',"Course Details")
@section('content')
    <section class="py-6" style="background-color: white;">
        <div class="container">
            <div class="row">
                <div class="col-12 col-md-8 mx-auto mb-4">
                    <div class="text-center">
                        <h3>{{ $exam->name ?? '' }}</h3>
                        <p class="text-justify" style="text-align: justify !important;">{!! $exam->description ?? '' !!}</p>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <p class="float-start fw-bolder">Exam Time : {{ $exam->minutes ?? '' }} minutes </p>
                            <p class="float-end fw-bolder">Full Mark : {{ $exam->questions->count() ?? '' }}</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 text-center">
                            <p class="fw-bolder" style="font-size: 20px;">Pass Score : {{ $exam->pass_mark }} %</p>
                        </div>
                    </div>
                </div>
                <form action="{{ route('frontend.v2.free-exam-result') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="studentId" value="{{ $studentId }}">


                    <input type="hidden" name="checkExamValidate" value="1">


                    <div class="col-md-8 mx-auto">
                        @foreach($exam->questions as $question)
                            <input type="hidden" name="exam_id" value="{{ $exam->id }}">
                            {{--                            <input type="hidden" name="question_id[]" value="{{ $question->id }}">--}}
                            <div class="card mb-2">
                                <div class="card-body">
                                    <h3 class="font-bold fw-bold text-editor-image">Q{{ $loop->iteration }}. {!! $question->question ?? '' !!}</h3>
                                    @if(!empty($question->question_image))
                                        <div class="mb-1">
                                            <img src="{{ asset($question->question_image) }}" class="img-fluid" alt="">
                                        </div>
                                    @endif
                                    <div style="margin-left: 25px;">
                                        @if($question->options)
                                            @foreach(json_decode($question->options ?? []) as $key => $options)
                                                <div class="form-check mb-2" style="font-size: 18px;">
                                                    <input class="form-check-input border border-dark"
                                                           type="radio"
                                                           name="{{$question->id}}[std_given_answer]"
                                                           value="{{ $key }}"
                                                           id="answer-label-{{$question->id}}-{{$key}}">
                                                    <label style="cursor: pointer;"
                                                           class="form-check-label"
                                                           for="answer-label-{{$question->id}}-{{$key}}">{{ $options ?? '' }} </label>
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        <div class="">
                            <button type="submit" class="btn btn-success float-end">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
