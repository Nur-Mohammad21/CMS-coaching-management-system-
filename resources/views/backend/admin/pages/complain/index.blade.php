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
                  <h2 class="text-white text-center">Complain Box</h2>
              </div>
              <div class="card-body">
                  <div class="row">
                      <div class="col-md-12">
                          <div class="card">
                              <div class="card-body">
                                  <table id="dataTableBtnComplain" class="table border border-dark table-bordered dt-responsive nowrap w-100 text-dark">
                                      <thead>
                                      <tr class="text-primary">
                                        <th scope="col" style="width: 10%;">Issue Name</th>
                                        <th scope="col" style="width: 20%;">Complain</th>
                                        <th scope="col">Student Name</th>
                                        <th scope="col" style="width: 10% !important;">Course Name</th>
                                        <th>Status</th>
                                        <th scope="col">Created At</th>
                                        <th scope="col">Updated At</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                      </thead>
                                      <tbody>
                                        @if ($complains->count() > 0)
                                        @foreach ($complains as $key => $complain)
                                          <tr class="fw-bold" style="background-color: {{ $complain->is_read == 0 ? '#e8edf0' : 'transparent' }}">
                                            <td scope="col" style="width: 10%;">{{ $complain->type }}</td>
                                            <td style="width: 30%;" class="justify-content-center text-wrap" style="word-wrap: break-word; word-break: break-all;">
                                                {{ $complain->message }}
                                            </td>
                                            <td scope="col">{{ $complain?->user?->name ?? '' }} <br>

                                               <span class="text-primary"> ID : </span> {{ $complain?->user?->unique_id ?? '' }}  <br>
                                               <span class="text-primary"> Phone : </span>  {{ $complain?->user?->phone ?? '' }} 

                                            </td>
                                            {{-- <td scope="col" style="width: 30% !important;">{{ \Illuminate\Support\Str::limit($complain?->course?->title, 10) ?? '' }}</td> --}}
                                            <td style="width: 20%;" class="justify-content-center text-wrap" style="word-wrap: break-word; word-break: break-all;">
                                                {{ $complain?->course?->title  ?? '' }}
                                            </td>
                                            <td scope="col">
                                                @if($complain->is_read == 0)
                                                <p class="text-danger">Unread</p>
                                                @else
                                                <p class="text-primary">read</p>
                                                @endif
                                            </td>
                                            <td scope="col">{{ $complain?->created_at->format('d-M-Y') }}<br><span class="text-primary">
                                                {{ $complain?->created_at?->format('h:i:s a') }}</td>

                                                <td scope="col">{{ $complain?->updated_at->format('d-M-Y') }}<br><span class="text-primary">
                                                    {{ $complain?->updated_at?->format('h:i:s a') }}</td>

                                            <th><a href="{{ route('admin.complain.delete',$complain->id) }}" class="btn btn-danger btn-sm">Delete</a>
                                              <a @can('Complain.Show') href="{{ route('admin.complain.show',$complain->id) }}" @endcan class="btn btn-primary btn-sm">View</a>
                                            </th>
                                          </tr>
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
