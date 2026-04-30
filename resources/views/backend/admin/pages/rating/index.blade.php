@extends('backend.admin.layouts.app')
@section('title', $title)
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
<div class="row">
    <div class="col-12">
        <div class="card border shadow">
            <div class="card-header text-white bg-dark">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-danger btn-sm float-end"><i class="mdi mdi-arrow-left"></i> Go Back</a>
                <h2 class="text-white text-center">Student Rating List</h2>
                <h5 class="text-center">Course : {{ $course->title }}</h5>
            </div>
            <div class="card-body">
                <div class="container">
                    <h2 class="text-center text-primary"> Select Course </h2>
                    <form action="{{ route('admin.course.select') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-7">
                                <select class="form-select" id="exampleSelect" name="course_id" aria-label="Default select example">
                                    <option selected> Select Course </option>
                                    @foreach($courses as $key => $course)
                                    <option value="{{ $course->id }}" {{ $course->id == $user->selected_course_id ? 'selected' : '' }}>
                                        {{ $course->title }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-5 text-right">
                                <button class="btn btn-primary">Select</button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <table id="dataTableBtn" class="table border border-dark table-bordered dt-responsive nowrap w-100 text-dark">
                                    <thead>
                                        <tr class="text-primary">
                                            <th scope="col">Student Name</th>
                                            <th scope="col">College</th>
                                            <th scope="col">Student ID</th>
                                            <th scope="col">Student Opinion </th>
                                            <th scope="col">Rating</th>
                                            <th scope="col">Created At</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if ($rattings->count() > 0)
                                        @foreach ($rattings as $key => $ratting)
                                        @php
                                        $user = App\Models\User::where('id',$ratting->user_id)->first();
                                        @endphp
                                        <tr class="fw-bold">
                                            <td scope="col">{{ $user?->name ?? '' }}</td>
                                            <td scope="col">{{ $user?->institute ?? '' }}</td>
                                            <td scope="col">{{ $user?->unique_id ?? '' }}</td>
                                            <td scope="col" style="width: 30%;"> <a @can('Complain.Show') href="#" @endcan id="replyStudentMessageView{{ $ratting->id }}" data-bs-toggle="modal" data-bs-target="#exampleModal{{ $ratting->id }}"> {{ \Illuminate\Support\Str::limit($ratting->review, 50) ?? '' }} </a> </td>

                                            <td scope="col">{{ $ratting->rating }}</td>

                                            <td scope="col">{{ $ratting?->created_at->format('d-M-Y') }}<br><span class="text-primary">
                                                    {{ $ratting?->created_at?->format('h:i:s a') }}</td>

                                            <th class="d-flex">

                                                {{-- @if($ratting->status == 1)
                                                <a @can('Complain.Show') href="{{ route('admin.rating.show',$ratting->id) }}" @endcan class="btn btn-primary btn-sm mr-2">Suspend</a>
                                                @else
                                                <a @can('Complain.Show') href="{{ route('admin.rating.active',$ratting->id) }}" @endcan class="btn btn-danger btn-sm mr-2">Active</a>
                                                @endif
                                                &nbsp; --}}
                                                <a onclick="deleteData({{ $ratting->id }})"
                                                    class="btn btn-sm btn-danger">Delete</a>
                                                <form action="{{ route('admin.rating.destroy', $ratting->id) }}"
                                                    id="delete-form-{{ $ratting->id }}" method="post" class="d-none">
                                                    @csrf
                                                    @method('DELETE')
                                                </form> &nbsp;



                                                {{-- <form action="{{ route('admin.rating.destroy', $ratting->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="ml-1 btn btn-danger btn-sm" type="submit">Delete</button>
                                                </form> &nbsp; --}}



                                                <a href="" id="replyStudentMessageView{{ $ratting->id }}" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#exampleModal{{ $ratting->id }}">View</a>
                                            </th>
                                        </tr>

                                        <div class="modal fade" id="exampleModal{{ $ratting->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header text-center">
                                                        <h5 class="modal-title text-center" id="exampleModalLabel{{ $ratting->id }}">
                                                            Student Opinion Detsils</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div style="width : 90%; margin: auto;">
                                                        <p class="justify-content-center" style="text-align: justify !important;"> {!! $ratting->review !!}</p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>





@endsection
@section('script')
<script>
    function adminReplayComment(id) {
        $("#adminReplayComment").modal('show')

        $("#commentId").val(id);
        $("#replayCommentForm").removeClass('d-none');
    }

</script>
@endsection
