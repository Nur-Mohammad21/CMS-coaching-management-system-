<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Ensiner Educare || Laravel</title>
    <!-- Favicon icon-->
    <link rel="shortcut icon" type="image/x-icon"
        href="http://localhost/cpanelms/lmsbackup/public/frontend/images/athena_logo.png">
    <link rel="stylesheet"
        href="http://localhost/cpanelms/lmsbackup/public/frontend/libs/bootstrap-select/dist/css/bootstrap-select.min.css">
    <link href="http://localhost/cpanelms/lmsbackup/public/frontend/fonts/feather/feather.css" rel="stylesheet">
    <link href="http://localhost/cpanelms/lmsbackup/public/frontend/libs/bootstrap-icons/font/bootstrap-icons.css"
        rel="stylesheet" />
    <link href="http://localhost/cpanelms/lmsbackup/public/frontend/libs/%40mdi/font/css/materialdesignicons.min.css"
        rel="stylesheet" />
    <link href="http://localhost/cpanelms/lmsbackup/public/frontend/libs/simplebar/dist/simplebar.min.css"
        rel="stylesheet">


    <!-- Theme CSS -->
    <link rel="stylesheet" href="http://localhost/cpanelms/lmsbackup/public/frontend/css/theme.min.css">
    <link rel="canonical" href="{{ url()->current() }}">
    <link href="http://localhost/cpanelms/lmsbackup/public/frontend/libs/tiny-slider/dist/tiny-slider.css"
        rel="stylesheet">


    <style>
        .scrollbar {
            height: 300px;
            overflow-y: scroll;
            margin-bottom: 25px;
        }

        #style-3::-webkit-scrollbar-track {
            -webkit-box-shadow: inset 0 0 6px rgba(0, 0, 0, 0.3);
            background-color: #F5F5F5;
        }

        #style-3::-webkit-scrollbar {
            width: 6px;
            background-color: #F5F5F5;
        }

        #style-3::-webkit-scrollbar-thumb {
            border-radius: 50px;
            background-color: #000000;
        }

        .post-message {
            height: auto;
            overflow: hidden;
            color: #050505;
            margin-bottom: 0px;
            transition: 0.5s all ease-in-out;
        }

        .showContent {
            height: auto;
            overflow: auto;
            transition: 0.5s all ease-in-out;
        }

        .comment-reply {
            position: relative;
            border-left: 2px solid #ccc;
            padding-left: 10px;
        }

        .comment-reply::before {
            content: '';
            position: absolute;
            top: 0;
            left: -10px;
            border-style: solid;
            border-width: 5px 0 5px 10px;
            border-color: transparent transparent transparent #ccc;
        }

        #imageContainer img {
            border-radius: 10% !important;
        }
    </style>
</head>

<body style="overflow:hidden;">



    <div class="" style="background: radial-gradient(#ffff0063,#a2ff97,#dfffc0a1);">
        <div class="row">
            <div class="col-md-5 mx-auto scrollbar" id="style-3" style="overflow-y: scroll;min-height: 100vh;">


                <div class="px-3" style="background: black;color: white;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="">
                            <h5 class="text-white">{{ $course->title ?? '' }}</h5>
                        </div>
                    </div>
                </div>

                <div class="p-2 bg-white mb-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex gap-2">
                            <div class="">
                                <h6 class="m-0 p-0"></h6>
                                <h3 class="m-0 p-0 fw-bold">
                                    <span>Complain Topic : </span> {{ $complain->type ?? '' }}
                                </h3>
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
                                                <form action=""
                                                    id="deleteForm" method="post" class="sr-only">
                                                    <input type="hidden" name="_token"
                                                        value="zTHMA2STRlSnoRnRAeHQEF18t3Y8c1UtMBXD8fsM"> <input
                                                        type="hidden" name="_method" value="DELETE">
                                                </form>
                                                <i class="mdi mdi-trash-can"></i> Delete
                                            </a>
                                        </span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <br><br>
                    <div class="comment-reply">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex gap-2">
                                <div class="d-inline-block"
                                    style="width: 40px;height: 40px;overflow: hidden;border-radius:50px;margin-bottom: 3px;">
                                    <img class="w-100 h-100" src="{{ asset($complain?->user?->image ?? '') }}"
                                        alt="">
                                </div>
                                <div class="">
                                    <h6 class="m-0 p-0">{{ $complain?->user?->name ?? '' }}</h6>
                                    <p class="m-0 p-0">{{ $complain->created_at->diffForHumans() }}</p>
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
                                                    <form
                                                        action=""
                                                        id="deleteForm" method="post" class="sr-only">
                                                        <input type="hidden" name="_token"
                                                            value="zTHMA2STRlSnoRnRAeHQEF18t3Y8c1UtMBXD8fsM"> <input
                                                            type="hidden" name="_method" value="DELETE">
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
                                <img class="img-fluid" src="{{ asset('img/'.$complain->image) }}"
                                    alt="" style="width: 80%; border-radius: 5%;">
                            </div>
                            {{-- {{ dd($complain) }} --}}
                            <p class="post-message p-3 justify-content-around rounded mt-3"
                                style="background: rgb(238, 236, 236); display: inline-block;">
                                {{ $complain->message }}</p>

                        </div>

                        <div class="">
                            <div class="">

                                <p class="m-0 p-0 text-center" style="color: #050505;">
                                    <a href="#" class="text-muted"
                                        onclick="showReplyForm('replyForm1')">Replyuu</a>
                                </p>
                            </div>
                        </div>


                        <div id="replyForm1" style="display: none;" class="p-2 bg-white mb-2"
                            style="scroll-margin-top: 100px;" id="createPost">

                            <form action="{{ route('admin.complain-replay-store') }}" enctype="multipart/form-data"
                                method="post" class="px-2 py-1" id="replayCommentForm">
                                @csrf
                                <div class="">
                                    <textarea name="message" class="form-control " id=""></textarea>
                                </div>
                                <div class="my-2">
                                    <label for="image">

                                        <div id="imageContainer" style="width: 100px; height: auto;">

                                        </div>

                                        <i class="mdi mdi-image mdi-24px"></i>
                                        <input type="file" id="image" name="image"
                                            class="hidden image-upload sr-only imageInput" hidden>
                                    </label>

                                    <input type="hidden" name="user_id" value="{{ $complain?->user?->id ?? '' }}">
                               
                                    <input type="hidden" name="commentable_id" value="{{ $complain->id }}">


                                  
                                    <button type="submit" class="btn btn-primary btn-sm float-end">bbPost</button>
                                </div>
                            </form>
                        </div>

                    </div>



                    @foreach ($complain->comments as $comment)
                        {{-- {{ dd($comment) }} --}}

                        <div class="ms-5 comment-reply">


                            <div class="d-flex justify-content-between align-items-center">

                                <div class="d-flex gap-2">
                                    <div class="d-inline-block"
                                        style="width: 40px;height: 40px;overflow: hidden;border-radius:50px;margin-bottom: 3px;">
                                        <img class="w-100 h-100"
                                            src="http://localhost/cpanelms/lmsbackup/public/images/kq8rmkdzlN8HufvJvmLzfIOmo4WzO5Hq7Y63owbv.jpg"
                                            alt="">
                                    </div>
                                    <div class="">
                                        <h6 class="m-0 p-0">{{ $comment?->user?->name ?? '' }}</h6>
                                        <p class="m-0 p-0">{{ $comment->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                                <div class="" style="cursor: pointer;">
                                    <h4 class="" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="mdi mdi-dots-vertical" style="font-size: 23px;"></i>
                                    </h4>
                                    <div class="dropdown ms-auto">
                                        <ul class="dropdown-menu">
                                            <li>
                                                <a
                                                    href="">
                                                    <span class="dropdown-item" style="cursor: pointer;">
                                                        <i class="mdi mdi-book-edit"></i> Edit
                                                    </span>
                                                </a>
                                            </li>
                                            <li>
                                                <span class="dropdown-item" style="cursor: pointer;">
                                                    <a href="javascript:void(0)"
                                                        onclick="event.preventDefault();document.getElementById('deleteForm').submit();">
                                                        <form
                                                            action=""
                                                            id="deleteForm" method="post" class="sr-only">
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
                                    <img class="img-fluid img-respon" src="{{ asset($comment->image) }}"
                                        alt="" style="width: 80%; border-radius: 5%;">
                                </div>
                                <p class="post-message p-3 justify-content-around rounded mt-2"
                                    style="background: rgb(238, 236, 236); display: inline-block;">
                                    {{ $comment->message }}</p>

                            </div>

                            <div class="">
                                <div class="">

                                    <p class="m-0 p-0 text-center" style="color: #050505;">
                                        <a href="#" class="text-muted"
                                            onclick="showReplyForm('replyForm{{ $comment->id }}')">Reply</a>
                                    </p>
                                </div>
                            </div>

                            <div id="replyForm{{ $comment->id }}" style="display: none;" class="p-2 bg-white mb-2"
                                style="scroll-margin-top: 100px;" id="createPost">

                                <form action="{{ route('admin.complain-replay-store') }}" method="post"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="">
                                        <textarea name="message" class="form-control " id=""></textarea>
                                    </div>
                                    <div class="my-2">
                                        <label for="image{{ $comment->id }}">
                                            <div id="imageContainer{{ $comment->id }}"
                                                style="width: 100px; height: auto;">

                                            </div>
                                            <i class="mdi mdi-image mdi-24px"></i>
                                            <input type="file" id="image{{ $comment->id }}" name="image"
                                                class="hidden sr-only imageInput{{ $comment->id }}" hidden>
                                        </label>

                                        <input type="hidden" name="user_id" value="{{ $complain?->user?->id ?? '' }}">
                                        <!-- <input type="hidden" id="commentId" name="commentId"
                                            value="{{ $comment->id }}"> -->
                                        <input type="hidden" name="commentable_id" value="{{ $complain->id }}">

                                        <button type="submit" class="btn btn-primary btn-sm float-end">aaPost</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <script src="http://localhost/cpanelms/lmsbackup/public/frontend/libs/jquery/dist/jquery.min.js"></script>
    <script src="http://localhost/cpanelms/lmsbackup/public/frontend/libs/bootstrap/dist/js/bootstrap.bundle.min.js">
    </script>
    <script src="http://localhost/cpanelms/lmsbackup/public/frontend/libs/simplebar/dist/simplebar.min.js"></script>
    <!-- Theme JS -->
    <script src="http://localhost/cpanelms/lmsbackup/public/frontend/js/theme.min.js"></script>
    <script src="http://localhost/cpanelms/lmsbackup/public/frontend/libs/tiny-slider/dist/min/tiny-slider.js"></script>
    <script src="http://localhost/cpanelms/lmsbackup/public/frontend/libs/%40popperjs/core/dist/umd/popper.min.js"></script>
    <script src="http://localhost/cpanelms/lmsbackup/public/frontend/libs/tippy.js/dist/tippy-bundle.umd.min.js"></script>
    <script src="http://localhost/cpanelms/lmsbackup/public/frontend/js/vendors/tnsSlider.js"></script>
    <script src="http://localhost/cpanelms/lmsbackup/public/frontend/js/vendors/tooltip.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="http://localhost/cpanelms/lmsbackup/public/frontend/js/vendors/editor.js"></script>

    <script>
        // Listen for file input change
        $('.imageInput').on('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    // Create an image element and set its source
                    const img = document.createElement('img');
                    img.src = event.target.result;
                    img.style.maxWidth = '100%'; // Adjust styling as needed
                    img.style.height = 'auto';
                    // Append the image to the container
                    $('#imageContainer').empty().append(img);
                };
                reader.readAsDataURL(file);
            }
        });





        $('.imageInput').on('change', function(event) {
            event.preventDefault();

            // Create a FormData object
            var formData = new FormData();

         

            // Append your data (e.g., file input value) to the FormData
            // Replace 'file' with the appropriate key for your data
            formData.append('file', $(this)[0].files[0]); // Use [0].files[0] to get the selected file
             // var storedData = localStorage.getItem('myData');
            // Make the AJAX request
            $.ajax({
                url: 'profile-edit/file/up', // Replace with your actual URL
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }, // Change to POST
                data: formData, // Pass the formData directly
                cache: true,
                contentType: false, // Set to false
                processData: false, // Set to false
                success: function(data) {

                
                },
            });
        });




        $('#closeButton').on('click', function() {
            if (currentImage) {
                currentImage.remove();
                currentImage = null;
            }
        });







        function showReplyForm(formId) {
            var x = document.getElementById(formId);
            if (x.style.display === "none") {
                x.style.display = "block";
            } else {
                x.style.display = "none";
            }
        }
    </script>





    <script>
        const openCommentModal = (id) => {
            $.get(`/student/post-all-comments/${id}`, function(data, status) {
                //alert("Data: " + data + "\nStatus: " + status);
                $('#commentModal').modal('show')
            });
        }
        const commentModalClose = () => {
            $('#commentModal').modal('hide')
        }

        console.log($('.showMore').innerHTML)

        $(".showMore").click(function() {
            $('.showMore').innerText = "Show Less...";
            $(this).parent().siblings().toggleClass('showContent')
        });
    </script>



    @foreach ($complain->comments as $comment)
        <script>
            $('.imageInput{{ $comment->id }}').on('change', function(e) {

                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        // Create an image element and set its source
                        const img = document.createElement('img');
                        img.src = event.target.result;
                        img.style.maxWidth = '100%'; // Adjust styling as needed
                        img.style.height = 'auto';
                        // Append the image to the container
                        $('#imageContainer{{ $comment->id }}').empty().append(img);
                    };
                    reader.readAsDataURL(file);
                }
            });
        </script>
    @endforeach
</body>

</html>
