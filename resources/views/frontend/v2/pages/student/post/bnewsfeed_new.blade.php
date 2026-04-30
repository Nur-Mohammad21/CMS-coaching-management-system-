{{-- @extends('frontend.v2.layout.app')


@section('style')
    <style>
        .scrollbar
        {
            height: 300px;
            overflow-y: scroll;
            margin-bottom: 25px;
        }
        #style-3::-webkit-scrollbar-track
        {
            -webkit-box-shadow: inset 0 0 6px rgba(0,0,0,0.3);
            background-color: #F5F5F5;
        }

        #style-3::-webkit-scrollbar
        {
            width: 6px;
            background-color: #F5F5F5;
        }

        #style-3::-webkit-scrollbar-thumb
        {
            background-color: #000000;
        }

    </style>
@endsection --}}
<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
  
    <title>{{ config('app.name') }} || @yield('title', 'Laravel')</title>
    <!-- Favicon icon-->
    <meta name="csrf_token" content="{{ csrf_token() }}" />
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('frontend/images/ensiner_logo.png') }}">
    <link rel="stylesheet" href="{{ asset('/') }}frontend/libs/bootstrap-select/dist/css/bootstrap-select.min.css">
    <link href="{{ asset('/') }}frontend/fonts/feather/feather.css" rel="stylesheet">
    <link href="{{ asset('/') }}frontend/libs/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="{{ asset('/') }}frontend/libs/%40mdi/font/css/materialdesignicons.min.css" rel="stylesheet" />
    <link href="{{ asset('/') }}frontend/libs/simplebar/dist/simplebar.min.css" rel="stylesheet">


    <!-- Theme CSS -->
    <link rel="stylesheet" href="{{ asset('/') }}frontend/css/theme.min.css">
    <link rel="canonical" href="{{ url()->current() }}">
    <link href="{{ asset('/') }}frontend/libs/tiny-slider/dist/tiny-slider.css" rel="stylesheet">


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
            height: 90px;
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

        .mdi-24px.mdi-set,
        .mdi-24px.mdi::before {
            font-size: 30px !important;

        }

        .mdi::before,
        .mdi-set {
            display: inline-block;
            font: normal normal normal 24px/1 "Material Design Icons";
            font-size: 24px;
            font-size: inherit;
            text-rendering: auto;
            line-height: normal;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
    </style>
</head>

<body style="overflow:hidden;">
    @include('sweetalert::alert')
    <div class="" style="background: radial-gradient(#ffff0063,#a2ff97,#dfffc0a1);">
        @php
            $user = auth()->user();
        @endphp

        <div id="replayPost">


            <div class="row">
                <div class="col-md-5 mx-auto scrollbar" id="style-3" style="overflow-y: scroll;min-height: 100vh;">
                    <div class="px-3" style="position: sticky;top: 0px;background: black;color: white;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="">
                                <a href="{{ route('student.dashboard') }}">
                                    <i class="mdi mdi-home mdi-24px"></i>
                                </a>
                            </div>
                            <div class="">
                                <h5 class="text-white">Community Post</h5>
                            </div>

                            <div class="">
                                <a href="#createPost">
                                    <i class="mdi mdi-plus-circle mdi-24px"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="p-2 bg-white mb-2" style="scroll-margin-top: 100px;" id="createPost">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex gap-2">
                                <div class="d-inline-block"
                                    style="width: 40px;height: 40px;overflow: hidden;margin-bottom: 3px;border-radius: 50px;">
                                    <img class="w-100 h-100"
                                        src="{{ $user->image ? asset($user->image) : defaultUserImage() }}"
                                        alt="">
                                </div>
                                <div class="mb-1">
                                    <h4 class="m-0 p-0">{{ $user->name ?? '' }}</h4>
                                    <p class="m-0 p-0">{{ $user->email ?? '' }}</p>
                                </div>
                            </div>
                            <div class="">
                                <h4 class="">Create Post <i class="mdi mdi-plus"></i></h4>
                            </div>
                        </div>
                        <form action="{{ route('student.post.store') }}" method="post" enctype="multipart/form-data"
                            id="">
                            @csrf
                            <div class="">
                                <textarea name="description" class="form-control @error('description') is-invalid @enderror" id=""></textarea>
                            </div>
                            <div class="my-2">

                                <label for="image">
                                    <i class="mdi mdi-image mdi-24px text-success"></i>
                                    <input type="file" id="image" name="image" class="hidden sr-only"
                                        onchange="previewImage();" hidden>

                                </label>

                                <button type="submit" class="btn btn-primary float-end">Post</button>

                                <img id="preview" src="#" alt=" "
                                    style="width: 100%; height: auto !important;" />
                            </div>
                        </form>
                    </div>
                    @foreach ($posts as $post)
                        <div class="p-2 bg-white mb-2">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex gap-2">
                                    <div class="d-inline-block"
                                        style="width: 40px;height: 40px;overflow: hidden;border-radius:50px;margin-bottom: 3px;">
                                        
                                        <img class="w-100 h-100"
                                            src="{{ optional($post->user)->image ? asset($post->user->image) : defaultUserImage() }}"
                                            alt="">
                                    </div>
                                    <div class="">
                                        <h4 class="m-0 p-0">{{ $user->name ?? '' }}</h4>

                                        <p class="m-0 p-0">{{ $user->email ?? '' }}</p>

                                    </div>
                                </div>
                                @if ($user->id == $post->user_id)
                                    <div class="" style="cursor: pointer;">
                                        <h4 class="" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="mdi mdi-dots-vertical" style="font-size: 23px;"></i>
                                        </h4>
                                        <div class="dropdown ms-auto">
                                            <ul class="dropdown-menu">
                                                <li>
                                                    <a href="{{ route('student.post.edit', $post->id) }}">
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
                                                                action="{{ route('student.post.destroy', $post->id) }}"
                                                                id="deleteForm" method="post" class="sr-only">
                                                                @csrf
                                                                @method('DELETE')
                                                            </form>
                                                            <i class="mdi mdi-trash-can"></i> Delete
                                                        </a>
                                                    </span>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <hr />
                            <div class="">
                                @if ($post->description)
                                    <div class="">
                                        {{-- <p class=""> {!! nl2br($post->description, 120 ?? '') !!} </p> --}}
                                        {{-- {!! nl2br(e(str_limit($post->description, 100, '...'))) !!} --}}
                                        {{-- {{ \Illuminate\Support\Str::limit($post->description, 140, '<h1>...See more') }} --}}

                                        @if (strlen($post->description) > 140)
                                            {{ \Illuminate\Support\Str::limit($post->description, 140) }}
                                            <a href="#" class="see-more">...See more</a>
                                        @else
                                            {{ $post->description }}
                                        @endif


                                        {{-- <small><a href="javascript:void(0)" class="showMore">Show More...</a></small> --}}
                                    </div>
                                @endif
                                @if ($post->image)
                                    <div class="">
                                        <img class="img-fluid" src="{{ asset($post->image) }}" alt="">
                                    </div>
                                @endif
                            </div>
                            <div class="mt-2">
                                <div class="d-flex justify-content-between">
                                    <p class="m-0 p-0" style="color: #050505;">
                                        {{ $post->created_at->diffForHumans() }}
                                    </p>
                                    <p class="m-0 p-0">
                                        {{-- data-bs-toggle="modal" data-bs-target="#exampleModal" --}}
                                        <a href="{{ route('student.post.show', $post->id) }}">Comments
                                            ({{ $post->comments->count() }})
                                        </a>
                                    </p>
                                    <p class="m-0 p-0" style="color: #050505;">
                                        Seen {{ $post->view_count ?? 0 }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>


    </div>


    <script src="{{ asset('/') }}frontend/libs/jquery/dist/jquery.min.js"></script>
    <script src="{{ asset('/') }}frontend/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('/') }}frontend/libs/simplebar/dist/simplebar.min.js"></script>
    <!-- Theme JS -->
    <script src="{{ asset('/') }}frontend/js/theme.min.js"></script>
    <script src="{{ asset('/') }}frontend/libs/tiny-slider/dist/min/tiny-slider.js"></script>
    <script src="{{ asset('/') }}frontend/libs/%40popperjs/core/dist/umd/popper.min.js"></script>
    <script src="{{ asset('/') }}frontend/libs/tippy.js/dist/tippy-bundle.umd.min.js"></script>
    <script src="{{ asset('/') }}frontend/js/vendors/tnsSlider.js"></script>
    <script src="{{ asset('/') }}frontend/js/vendors/tooltip.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('/') }}frontend/js/vendors/editor.js"></script>
    <script src="{{ asset('frontend/js/communitypost.js') }}"></script>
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


    <script>
        function previewImage() {
            var file = document.getElementById('image').files[0];
            var reader = new FileReader();

            reader.onloadend = function() {
                document.getElementById('preview').src = reader.result;
            }

            if (file) {
                reader.readAsDataURL(file);
            } else {
                document.getElementById('preview').src = "";
            }
        }
    </script>


</body>

</html>
