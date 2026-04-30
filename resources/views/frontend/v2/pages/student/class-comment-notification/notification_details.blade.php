@extends('frontend.v2.pages.student.layout.student_layout')
@section('student_content')
    <div class="row">
        <div class="col-md-12">
        <!-- Card -->
        <div class="card">
            <!-- Card header -->
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <!-- Notification -->
                    <h3 class="mb-0">Class Comment Details</h3>
                </div>
            </div>
            <!-- Card body -->
            <div class="card-body">
               
                <div class="border-bottom mb-3">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <div>
                                <p class="mb-0 text-body">{!! $comment->message !!}</p>
                                <span class="fs-6 text-muted">
                                <span>
                                    <span class="fe fe-watch text-success me-1"></span>{{ $comment->created_at->format("M d") }}</span>
                                    <span class="ms-1">{{ $comment->created_at->format("H:i A") }}</span>
                                </span>
                            </div>
                         </li>
                      
                    </ul>
                    
                    
                </div>
               
               
            </div>
        </div>
    </div>
    </div>
@endsection
