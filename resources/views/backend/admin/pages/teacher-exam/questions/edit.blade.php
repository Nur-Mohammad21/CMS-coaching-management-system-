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
        <form action="{{ route('admin.teacher_exam.question-update',[$exam->id,$question->id]) }}" method="post" class="card bg-white" enctype="multipart/form-data">
            @csrf
            @method('put')
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <h4 class="d-inline-block">Create Question - start your serial number from - {{ $exam->questions->count() + 1}}</h4>
                        <a href="{{ route('admin.teacher_exam.question-index',$exam->id) }}" class="btn btn-danger btn-sm float-end">Go Back</a>
                        <button type="submit" class="btn btn-primary btn-sm float-end">Update Question</button>
                    </div>
                </div>
                <div class="row" id="addRowHere">
                    <div id="addCOlumn" class="col-md-12">
                        <div class="card shadow mb-2">
                            <div class="card-header bg-secondary text-white">Question</div>
                            <div class="card-body">
                                <div class="mb-2">
                                    <input type="text" class="form-control mb-1" name="q" value="{{ $question->question }}" placeholder="Input Here Text Question">
                                    <input type="file" name="q_image" class="form-control dropify" data-default-file="{{ asset($question->question_image) }}" />

                                </div>
                                <div class="mb-2">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="input-group mb-1">
                                                <label for="option1" class="input-group-text">
                                                    <input id="option1"
                                                           name="answer"
                                                           class="form-check-input mt-0"
                                                           type="radio"
                                                           value="option1"
                                                           {{$question->answer == 'option1' ? 'checked' : ''}}
                                                           aria-label="Radio button for following text input">
                                                </label>
                                                <input type="text" class="form-control"
                                                       name="option[option1]" value="{{ $optionItem[0] ?? '' }}"
                                                       aria-label="Option One">
                                            </div>
                                            <div class="input-group mb-1">
                                                <label for="option3" class="input-group-text">
                                                    <input id="option3"
                                                           name="answer"
                                                           class="form-check-input mt-0"
                                                           type="radio"
                                                           value="option2"
                                                           {{$question->answer == 'option2' ? 'checked' : ''}}
                                                           aria-label="Radio button for following text input">
                                                </label>
                                                <input type="text"
                                                       class="form-control"
                                                       name="option[option2]"
                                                       value="{{ $optionItem[1] ?? '' }}"
                                                       aria-label="Text input with radio button">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="input-group mb-1">
                                                <label for="option2" class="input-group-text">
                                                    <input id="option2"
                                                           name="answer"
                                                           class="form-check-input mt-0"
                                                           type="radio"
                                                           value="option3"
                                                           {{$question->answer == 'option3' ? 'checked' : ''}}
                                                           aria-label="Radio button for following text input">
                                                </label>
                                                <input type="text"
                                                       class="form-control"
                                                       name="option[option3]"
                                                       value="{{ $optionItem[2] ?? '' }}"
                                                       aria-label="Text input with radio button">
                                            </div>
                                            <div class="input-group">
                                                <label for="option4" class="input-group-text">
                                                    <input id="option4"
                                                           name="answer"
                                                           class="form-check-input mt-0"
                                                           type="radio"
                                                           value="option4"
                                                           {{$question->answer == 'option4' ? 'checked' : ''}}
                                                           aria-label="Radio button for following text input">
                                                </label>
                                                <input type="text" class="form-control"
                                                       name="option[option4]"
                                                       value="{{$optionItem[3] ?? ''}}"
                                                       aria-label="Text input with radio button">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="">
                                    <input type="text" value="{{ $question->explanation ?? "" }}" name="explanation"class="form-control mb-1" placeholder="Input Here Text Explanation">
                                    <input type="file" name="image_explanation" class="form-control dropify" data-default-file="{{ asset($question->explanation_image) }}" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

@endsection



























{{--
@section('script')
    <script>
            new FroalaEditor('textarea',{
                imageUploadParam: 'image_param',
                imageUploadMethod: 'POST',
                imageMultipleStyles: true,
                imageUploadURL: '{{ route('editor.image.upload') }}',
                imageUploadParams: {
                    froal:true,
                    _token:"{{ csrf_token() }}"
                }
            });

        var switchLabelName = 0;
        $('#addFiled').click(() => {
            switchLabelName = switchLabelName + 1;
            // console.log(switchLabelName)
            var row = `
            <div class="col-md-12" id="inputRow">
                <div class="card shadow border border-secondary">
                    <div class="card-body">
                        <div class="mb-2">
                            <textarea id="textarea-${switchLabelName}" name="questions[question${switchLabelName}][q]" placeholder="Input Your Question" class="form-control editor-${switchLabelName}" rows="1"></textarea>
                        </div>
                        <div class="mb-2">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="input-group mb-1">
                                        <label for="option1-${switchLabelName}" class="input-group-text">
                                            <input id="option1-${switchLabelName}" name="questions[question${switchLabelName}][answer]" class="form-check-input mt-0" type="radio" value="option1" aria-label="Radio button for following text input">
                                        </label>
                                        <input type="text" class="form-control" name="questions[question${switchLabelName}][option][option1]" value="A" aria-label="Option One">
                                    </div>
                                    <div class="input-group">
                                        <label for="option2-${switchLabelName}"  class="input-group-text">
                                            <input id="option2-${switchLabelName}" name="questions[question${switchLabelName}][answer]" class="form-check-input mt-0" type="radio" value="option3" aria-label="Radio button for following text input">
                                        </label>
                                        <input type="text" class="form-control" name="questions[question${switchLabelName}][option][option3]" value="C" aria-label="Text input with radio button">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="input-group mb-1">
                                        <label for="option3-${switchLabelName}" class="input-group-text">
                                            <input id="option3-${switchLabelName}" name="questions[question${switchLabelName}][answer]" class="form-check-input mt-0" type="radio" value="option2" aria-label="Radio button for following text input">
                                        </label>
                                        <input type="text" class="form-control" name="questions[question${switchLabelName}][option][option2]" value="B" aria-label="Text input with radio button">
                                    </div>
                                    <div class="input-group">
                                        <label for="option4-${switchLabelName}" class="input-group-text">
                                            <input id="option4-${switchLabelName}" name="questions[question${switchLabelName}][answer]" class="form-check-input mt-0" type="radio" value="option4" aria-label="Radio button for following text input">
                                        </label>
                                        <input type="text" class="form-control" name="questions[question${switchLabelName}][option][option4]" value="D" aria-label="Text input with radio button">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="">
                            <textarea placeholder="Input Your Question" name="questions[question${switchLabelName}][explanation]" class="form-control editor-${switchLabelName}" rows="1"></textarea>
                        </div>
                    </div>
                    <div class="card-footer">
                        <a class="btn btn-sm btn-danger shadow" id="removeRow">X</a>
                    </div>
                </div>
            </div>`
            ;

            $("#addRowHere").append(row);

            $("#addRowHere").find(`.editor-${switchLabelName}`).each(function () {
                new FroalaEditor(this, {
                    imageUploadParam: 'image_param',
                    imageUploadMethod: 'POST',
                    imageUploadURL: '{{ route('editor.image.upload') }}',
                    imageUploadParams: {
                        froal: true,
                        _token: "{{ csrf_token() }}"
                    }
                });
            });
        });

        $("#removeRow").click(() => {
            $(this).closest().remove();
        });

        $(document).on('click', '#removeRow', function () {
            $(this).closest('#inputRow').remove();
        });

        function setId(id) {
            console.log(id);
            $.post('{{ route('set-chapter-id') }}', {chapter_id: id}, function (response) {
                console.log(response);
            });
        }

        new FroalaEditor('.editor');
    </script>
@endsection
    --}}
