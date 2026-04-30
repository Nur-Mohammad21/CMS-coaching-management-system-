@extends('frontend.v2.layout.app')
@section('title',"Category Course")
@section('content')
    <section class="py-4 py-lg-6 bg-primary">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-12">
                    <div>
                        <h1 class="text-white mb-1 display-4">Genius Course Teachers</h1>
                        <p class="mb-0 text-white lead"> Total no of Teachers for you : {{ $teachers->count() }} </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="py-7">
        <div class="container">
            <div class="row mb-6">
                @foreach($teachers as $teacher)
                <div class="col-lg-3 col-md-6 col-12 mb-3">
                    <!-- Card -->
                    @include('frontend.v2.components.instructor.teacher_card',['teacher'=>$teacher])
                </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection


