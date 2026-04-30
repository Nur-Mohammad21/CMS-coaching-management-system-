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
        <form action="{{ route('admin.exam.question-store',$exam->id) }}" method="post" class="card bg-white" enctype="multipart/form-data">
            @csrf
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12 ">
                      
                      <div class="row">
                        <div class="col-5">
                         <h4 class="d-inline-block">Create Question - start your serial number from - {{ $exam->questions->count() + 1}}</h4>
                         </div>

                         <div class="col-7 text-right" style="text-align: right !important;">
                        <a href="{{ route('admin.exam.question-index',$exam->id) }}" class="btn btn-danger btn-sm">Go Back</a>
                        <button type="submit" class="btn btn-primary btn-sm ">Save Question</button>
                        <a id="addFiled" class="btn btn-sm btn-dark shadow">+ Add Question</a>
                        <button id="addAllFiled" class="btn btn-sm btn-info shadow">+ Add All</button>
                          </div>
                        </div>

                    </div>
                </div>
                <div class="row" id="addRowHere">
                    <div id="addCOlumn" class="col-md-12">
                        <div class="card shadow mb-2">
                            <div class="card-header bg-secondary text-white">Question - {{ $exam->questions->count() + 1 }}</div>
                            <div class="card-body">
                                <div class="mb-2">
                                    <input type="text" class="form-control mb-1" name="questions[question][q]" placeholder="Input Here Text Question">
                                    <input type="file" id="questions" class="form-control mb-1" name="questions[question][q_image]" placeholder="Input Here Image Question">
                                    <div id="showQuesationImage">
                                    </div>
                                </div>
                                <div class="mb-2">
                                    <div class="row">
                                        <div class="col-md-6 mb-2">
                                            <div class="input-group">
                                                <label for="option1" class="input-group-text">
                                                    <input id="option1"
                                                           name="questions[question][answer]"
                                                           class="form-check-input mt-0"
                                                           type="radio"
                                                           value="option1"
                                                           aria-label="Radio button for following text input">
                                                </label>
                                                <input type="text"
                                                       class="form-control"
                                                       name="questions[question][option][option1]"
                                                       value="A"
                                                       aria-label="Text input with radio button">
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <div class="input-group">
                                                <label for="option2" class="input-group-text">
                                                    <input id="option2"
                                                           name="questions[question][answer]"
                                                           class="form-check-input mt-0"
                                                           type="radio"
                                                           value="option2"
                                                           aria-label="Radio button for following text input">
                                                </label>
                                                <input type="text"
                                                       class="form-control"
                                                       name="questions[question][option][option2]"
                                                       value="B"
                                                       aria-label="Text input with radio button">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="input-group">
                                                <label for="option3" class="input-group-text">
                                                    <input id="option3"
                                                           name="questions[question][answer]"
                                                           class="form-check-input mt-0"
                                                           type="radio"
                                                           value="option3"
                                                           aria-label="Radio button for following text input">
                                                </label>
                                                <input type="text"
                                                       class="form-control"
                                                       name="questions[question][option][option3]"
                                                       value="C"
                                                       aria-label="Text input with radio button">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="input-group">
                                                <label for="option4" class="input-group-text">
                                                    <input id="option4"
                                                           name="questions[question][answer]"
                                                           class="form-check-input mt-0"
                                                           type="radio"
                                                           value="option4"
                                                           aria-label="Radio button for following text input">
                                                </label>
                                                <input type="text"
                                                       class="form-control"
                                                       name="questions[question][option][option4]"
                                                       value="D"
                                                       aria-label="Text input with radio button">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="">
{{--                                                <textarea placeholder="Input Your Question"--}}
{{--                                                          name="questions[question][explanation]"--}}
{{--                                                          class="form-control editor"--}}
{{--                                                          rows="1"></textarea>--}}
                                    <input type="text" name="questions[question][explanation]"class="form-control mb-1" placeholder="Input Here Text Explanation">
                                    <input type="file" id="questionsSolve" name="questions[question][image_explanation]"class="form-control mb-1" placeholder="Input Here Image Explanation">
                                    <div id="showQuesationImageSolve">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <a id="addQuestionsFiled" class="btn btn-sm btn-dark shadow float-end">+ Add Question</a> &nbsp; &nbsp;

                <button type="submit" class="btn btn-primary btn-sm">Save Question</button>
            </div>
        </form>
    </div>

@endsection
@section('script')
    <script>
        var switchLabelName = 0;

        $('#addFiled').click(() => {
            switchLabelName = switchLabelName + 1;

            const serialNumber = switchLabelName + {{$exam->questions->count()+1}}
            // console.log(switchLabelName)
            var row = `
            <div class="col-md-12" id="inputRow">
                <div class="card shadow border border-secondary">
                            <div class="card-header bg-secondary text-white">Question - ${serialNumber}</div>
                                                <div class="card-body">
                                <div class="mb-2">
                                    <input type="text" class="form-control mb-1" name="questions[question${switchLabelName}][q]" placeholder="Input Here Text Question">
                                    <input type="file" id="questions${switchLabelName}" class="form-control mb-1" name="questions[question${switchLabelName}][q_image]" placeholder="Input Here Image Question">
                                    <div id="showQuesationImage${switchLabelName}">
                                    </div>
                                    </div>
                                <div class="mb-2">
                                    <div class="row">
                                        <div class="col-md-6 mb-2">
                                            <div class="input-group">
                                                <label for="option1${switchLabelName}" class="input-group-text">
                                                    <input id="option1${switchLabelName}"
                                                           name="questions[question${switchLabelName}][answer]"
                                                           class="form-check-input mt-0"
                                                           type="radio"
                                                           value="option1"
                                                           aria-label="Radio button for following text input">
                                                </label>
                                                <input type="text"
                                                       class="form-control"
                                                       name="questions[question${switchLabelName}][option][option1]"
                                                       value="A"
                                                       aria-label="Text input with radio button">
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <div class="input-group">
                                                <label for="option2${switchLabelName}" class="input-group-text">
                                                    <input id="option2${switchLabelName}"
                                                           name="questions[question${switchLabelName}][answer]"
                                                           class="form-check-input mt-0"
                                                           type="radio"
                                                           value="option2"
                                                           aria-label="Radio button for following text input">
                                                </label>
                                                <input type="text"
                                                       class="form-control"
                                                       name="questions[question${switchLabelName}][option][option2]"
                                                       value="B"
                                                       aria-label="Text input with radio button">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="input-group">
                                                <label for="option3${switchLabelName}" class="input-group-text">
                                                    <input id="option3${switchLabelName}"
                                                           name="questions[question${switchLabelName}][answer]"
                                                           class="form-check-input mt-0"
                                                           type="radio"
                                                           value="option3"
                                                           aria-label="Radio button for following text input">
                                                </label>
                                                <input type="text"
                                                       class="form-control"
                                                       name="questions[question${switchLabelName}][option][option3]"
                                                       value="C"
                                                       aria-label="Text input with radio button">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="input-group">
                                                <label for="option4${switchLabelName}" class="input-group-text">
                                                    <input id="option4${switchLabelName}"
                                                           name="questions[question${switchLabelName}][answer]"
                                                           class="form-check-input mt-0"
                                                           type="radio"
                                                           value="option4"
                                                           aria-label="Radio button for following text input">
                                                </label>
                                                <input type="text"
                                                       class="form-control"
                                                       name="questions[question${switchLabelName}][option][option4]"
                                                       value="D"
                                                       aria-label="Text input with radio button">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="">
                <input type="text" name="questions[question${switchLabelName}][explanation]"class="form-control mb-1" placeholder="Input Here Text Explanation">
                <input type="file"  id="questionsSolve${switchLabelName}" name="questions[question${switchLabelName}][image_explanation]"class="form-control mb-1" placeholder="Input Here Image Explanation">
                 <div id="showQuesationImageSolve${switchLabelName}">
                                    </div>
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




        $('#addQuestionsFiled').click(() => {
            switchLabelName = switchLabelName + 1;

            const serialNumber = switchLabelName + {{$exam->questions->count()+1}}
            // console.log(switchLabelName)
            var row = `
            <div class="col-md-12" id="inputRow">
                <div class="card shadow border border-secondary">
                            <div class="card-header bg-secondary text-white">Question - ${serialNumber}</div>
                                                <div class="card-body">
                                <div class="mb-2">
                                    <input type="text" class="form-control mb-1" name="questions[question${switchLabelName}][q]" placeholder="Input Here Text Question">
                                    <input type="file" id="questions${switchLabelName}" class="form-control mb-1" name="questions[question${switchLabelName}][q_image]" placeholder="Input Here Image Question">
                                    <div id="showQuesationImage${switchLabelName}">
                                    </div>
                                    </div>
                                <div class="mb-2">
                                    <div class="row">
                                        <div class="col-md-6 mb-2">
                                            <div class="input-group">
                                                <label for="option1${switchLabelName}" class="input-group-text">
                                                    <input id="option1${switchLabelName}"
                                                           name="questions[question${switchLabelName}][answer]"
                                                           class="form-check-input mt-0"
                                                           type="radio"
                                                           value="option1"
                                                           aria-label="Radio button for following text input">
                                                </label>
                                                <input type="text"
                                                       class="form-control"
                                                       name="questions[question${switchLabelName}][option][option1]"
                                                       value="A"
                                                       aria-label="Text input with radio button">
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <div class="input-group">
                                                <label for="option2${switchLabelName}" class="input-group-text">
                                                    <input id="option2${switchLabelName}"
                                                           name="questions[question${switchLabelName}][answer]"
                                                           class="form-check-input mt-0"
                                                           type="radio"
                                                           value="option2"
                                                           aria-label="Radio button for following text input">
                                                </label>
                                                <input type="text"
                                                       class="form-control"
                                                       name="questions[question${switchLabelName}][option][option2]"
                                                       value="B"
                                                       aria-label="Text input with radio button">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="input-group">
                                                <label for="option3${switchLabelName}" class="input-group-text">
                                                    <input id="option3${switchLabelName}"
                                                           name="questions[question${switchLabelName}][answer]"
                                                           class="form-check-input mt-0"
                                                           type="radio"
                                                           value="option3"
                                                           aria-label="Radio button for following text input">
                                                </label>
                                                <input type="text"
                                                       class="form-control"
                                                       name="questions[question${switchLabelName}][option][option3]"
                                                       value="C"
                                                       aria-label="Text input with radio button">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="input-group">
                                                <label for="option4${switchLabelName}" class="input-group-text">
                                                    <input id="option4${switchLabelName}"
                                                           name="questions[question${switchLabelName}][answer]"
                                                           class="form-check-input mt-0"
                                                           type="radio"
                                                           value="option4"
                                                           aria-label="Radio button for following text input">
                                                </label>
                                                <input type="text"
                                                       class="form-control"
                                                       name="questions[question${switchLabelName}][option][option4]"
                                                       value="D"
                                                       aria-label="Text input with radio button">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="">
                <input type="text" name="questions[question${switchLabelName}][explanation]"class="form-control mb-1" placeholder="Input Here Text Explanation">
                <input type="file"  id="questionsSolve${switchLabelName}" name="questions[question${switchLabelName}][image_explanation]"class="form-control mb-1" placeholder="Input Here Image Explanation">
                 <div id="showQuesationImageSolve${switchLabelName}">
                                    </div>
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

           $('#addAllFiled').click(() => {
        const totalMark = {{ $exam->full_mark }};
        $('#addAllFiled').prop('disabled', true);
        for (let i = 1; i < totalMark; i++) {
            switchLabelName = switchLabelName + 1;

            const serialNumber = switchLabelName + {{$exam->questions->count()+1}}
            // console.log(switchLabelName)
            var row = `
            <div class="col-md-12" id="inputRow">
                <div class="card shadow border border-secondary">
                            <div class="card-header bg-secondary text-white">Question - ${serialNumber}</div>
                                                <div class="card-body">
                                <div class="mb-2">
                                    <input type="text" class="form-control mb-1" name="questions[question${switchLabelName}][q]" placeholder="Input Here Text Question">
                                    <input type="file" id="questions${switchLabelName}" class="form-control mb-1" name="questions[question${switchLabelName}][q_image]" placeholder="Input Here Image Question">
                                    <div id="showQuesationImage${switchLabelName}">
                                    </div>
                                    </div>
                                <div class="mb-2">
                                    <div class="row">
                                        <div class="col-md-6 mb-2">
                                            <div class="input-group">
                                                <label for="option1${switchLabelName}" class="input-group-text">
                                                    <input id="option1${switchLabelName}"
                                                        name="questions[question${switchLabelName}][answer]"
                                                        class="form-check-input mt-0"
                                                        type="radio"
                                                        value="option1"
                                                        aria-label="Radio button for following text input">
                                                </label>
                                                <input type="text"
                                                    class="form-control"
                                                    name="questions[question${switchLabelName}][option][option1]"
                                                    value="A"
                                                    aria-label="Text input with radio button">
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <div class="input-group">
                                                <label for="option2${switchLabelName}" class="input-group-text">
                                                    <input id="option2${switchLabelName}"
                                                        name="questions[question${switchLabelName}][answer]"
                                                        class="form-check-input mt-0"
                                                        type="radio"
                                                        value="option2"
                                                        aria-label="Radio button for following text input">
                                                </label>
                                                <input type="text"
                                                    class="form-control"
                                                    name="questions[question${switchLabelName}][option][option2]"
                                                    value="B"
                                                    aria-label="Text input with radio button">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="input-group">
                                                <label for="option3${switchLabelName}" class="input-group-text">
                                                    <input id="option3${switchLabelName}"
                                                        name="questions[question${switchLabelName}][answer]"
                                                        class="form-check-input mt-0"
                                                        type="radio"
                                                        value="option3"
                                                        aria-label="Radio button for following text input">
                                                </label>
                                                <input type="text"
                                                    class="form-control"
                                                    name="questions[question${switchLabelName}][option][option3]"
                                                    value="C"
                                                    aria-label="Text input with radio button">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="input-group">
                                                <label for="option4${switchLabelName}" class="input-group-text">
                                                    <input id="option4${switchLabelName}"
                                                        name="questions[question${switchLabelName}][answer]"
                                                        class="form-check-input mt-0"
                                                        type="radio"
                                                        value="option4"
                                                        aria-label="Radio button for following text input">
                                                </label>
                                                <input type="text"
                                                    class="form-control"
                                                    name="questions[question${switchLabelName}][option][option4]"
                                                    value="D"
                                                    aria-label="Text input with radio button">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="">
                <input type="text" name="questions[question${switchLabelName}][explanation]"class="form-control mb-1" placeholder="Input Here Text Explanation">
                <input type="file"  id="questionsSolve${switchLabelName}" name="questions[question${switchLabelName}][image_explanation]"class="form-control mb-1" placeholder="Input Here Image Explanation">
                <div id="showQuesationImageSolve${switchLabelName}">
                                    </div>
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
                    }
        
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




        $(document).on("change", "[id^=questions]", function(event) {
            event.preventDefault();
            const file = event.target.files[0]; // Use 'event' consistently
            const textareaImageIdreplyTwo = $(this).attr("id").replace("questions", "");
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    event.preventDefault();
                    // Create an image element and set its source
                    const img = document.createElement('img');
                    img.src = event.target.result;
                    img.style.maxWidth = '100%'; // Adjust styling as needed
                    img.style.height = '400px';
                    // Append the image to the container
                    $('#showQuesationImage' + textareaImageIdreplyTwo).empty();
                    $('#showQuesationImage' + textareaImageIdreplyTwo).append(img);
                };
                reader.readAsDataURL(file);
            }
        });



        $(document).on("change", "[id^=questionsSolve]", function(event) {
            event.preventDefault();
            const file = event.target.files[0]; // Use 'event' consistently
            const textareaImageIdreplyTwo = $(this).attr("id").replace("questions", "");
        
            
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    event.preventDefault();
                    // Create an image element and set its source
                    const img = document.createElement('img');
                    img.src = event.target.result;
                    img.style.maxWidth = '100%'; // Adjust styling as needed
                    img.style.height = '400px';
                    // Append the image to the container
                    $('#showQuesationImageSolve' + textareaImageIdreplyTwo).empty();
                    $('#showQuesationImageSolve' + textareaImageIdreplyTwo).append(img);
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
@endsection















{{--<div class="card-body">
    <div class="mb-2">
        <input type="text" class="form-control mb-1" name="questions[question${switchLabelName}][q]" placeholder="Input Here Text Question">
        <input type="file" class="form-control mb-1" name="questions[question${switchLabelName}][q_image]" placeholder="Input Here Image Question">
    </div>
    <div class="mb-2">
        <div class="row">
            <div class="col-md-6">
                <div class="input-group mb-1">
                    <label for="option1" class="input-group-text">
                        <input id="option1"
                               name="questions[question${switchLabelName}][answer]"
                               class="form-check-input mt-0"
                               type="radio"
                               value="option1"
                               aria-label="Radio button for following text input">
                    </label>
                    <input type="text" class="form-control"
                           name="questions[question${switchLabelName}][option][option1]" value="A"
                           aria-label="Option One">
                </div>
                <div class="input-group">
                    <label for="option2" class="input-group-text">
                        <input id="option2"
                               name="questions[question${switchLabelName}][answer]"
                               class="form-check-input mt-0"
                               type="radio"
                               value="option2"
                               aria-label="Radio button for following text input">
                    </label>
                    <input type="text"
                           class="form-control"
                           name="questions[question${switchLabelName}][option][option3]"
                           value="B"
                           aria-label="Text input with radio button">
                </div>
            </div>
            <div class="col-md-6">
                <div class="input-group mb-1">
                    <label for="option3" class="input-group-text">
                        <input id="option3"
                               name="questions[question${switchLabelName}][answer]"
                               class="form-check-input mt-0"
                               type="radio"
                               value="option3"
                               aria-label="Radio button for following text input">
                    </label>
                    <input type="text"
                           class="form-control"
                           name="questions[question${switchLabelName}][option][option2]"
                           value="C"
                           aria-label="Text input with radio button">
                </div>
                <div class="input-group">
                    <label for="option4" class="input-group-text">
                        <input id="option4"
                               name="questions[question${switchLabelName}][answer]"
                               class="form-check-input mt-0"
                               type="radio"
                               value="option4"
                               aria-label="Radio button for following text input">
                    </label>
                    <input type="text" class="form-control"
                           name="questions[question${switchLabelName}][option][option4]"
                           value="D"
                           aria-label="Text input with radio button">
                </div>
            </div>
        </div>
    </div>
    <div class="">
        <input type="text" name="questions[question${switchLabelName}][explanation]"class="form-control mb-1" placeholder="Input Here Text Explanation">
        <input type="file" name="questions[question${switchLabelName}][image_explanation]"class="form-control mb-1" placeholder="Input Here Image Explanation">
    </div>
</div>--}}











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
