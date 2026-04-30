@if($teachers->count() > 0)
    <section class="my-4">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h3 class="mb-2 text-capitalize">Meet with our
                        genius {{ $teachers->count() > 1 ? 'Teacher’s' : 'Teacher' }} </h3>
                    {{--                - ( {{ $teachers->count() }} {{ $teachers->count() > 1 ? 'Teacher’s' : 'Teacher' }} )--}}
                </div>
            </div>

            {{--        <div class="position-relative">--}}
            {{--            <ul class="controls instrucorSliderController mt-md-4">--}}
            {{--                <li class="prev">--}}
            {{--                    <i class="fe fe-chevron-left"></i>--}}
            {{--                </li>--}}
            {{--                <li class="next">--}}
            {{--                    <i class="fe fe-chevron-right"></i>--}}
            {{--                </li>--}}
            {{--            </ul>--}}
            {{--            <div class="instrucorSlider">--}}
            {{--                @foreach($teachers as $teacher )--}}
            {{--                    <div class="item">--}}
            {{--                        @include('frontend.v2.components.instructor.teacher_card',['teacher'=>$teacher])--}}
            {{--                    </div>--}}
            {{--                @endforeach--}}
            {{--            </div>--}}
            {{--        </div>--}}

            <div class="row">
                @foreach($teachers as $teacher)
                    <div class="col-md-3 mb-3">
                        @include('frontend.v2.components.instructor.teacher_card',['teacher'=>$teacher])
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
