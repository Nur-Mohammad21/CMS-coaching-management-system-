@extends('frontend.v2.layout.app')
@section('content')
    <!-- Page header -->
    <section class="py-lg-6 py-4 bg-primary" style="position: sticky;top: 0;z-index: 1">
        <div class="container">
            <div class="row">
                <div class="col-xl-12 col-lg-12 col-md-12 col-12">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="text-white mb-0">Remaining Exam Time: </h3>
                        <h3 class="text-white mb-0" id="endTime"></h3>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <input type="radio" name="demo" value="demo" id="demo">
    <!-- Content -->
    {{-- Remove Container Here --}}

    <section class="py-6" style="background-color: white !important;">
        <div class="row">
            <div class="col-12 col-md-8 mx-auto mb-4">
                <div class="text-center">
                    <h3>{{ $exam->name ?? '' }}</h3>
                    <p>{!! $exam->description ?? '' !!}</p>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <p class="float-start fw-bolder px-3">Exam Time : {{ $exam->minutes ?? '' }} minutes</p>
                        <p class="float-end fw-bolder px-3">Full Mark : {{ $exam->questions->count() ?? '' }}</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 text-center">
                        <p class="fw-bolder" style="font-size: 20px;">Pass Score : {{ $exam->pass_mark }} %</p>
                    </div>
                </div>
            </div>

            <form action="{{ route('student.submit-questions') }}" method="post" id="questionForm"
                enctype="multipart/form-data">
                @csrf
                <div class="col-md-8 mx-auto">
                    @foreach ($question as $question)
                        <div class="mb-5">
                            <input type="hidden" name="exam_id" value="{{ $exam->id }}">
                            {{--                            <input type="hidden" name="question_id[]" value="{{ $question->id }}"> --}}
                            @if (!empty($question->question))
                                <h6 class="font-bold fw-bold text-editor-image px-3" style="font-size: 20px">
                                    Q{{ $loop->iteration }}. {!! $question->question ?? '' !!}</h6>
                            @else
                                <h6 class="font-bold fw-bold text-editor-image  px-3" style="font-size: 20px">
                                    Q{{ $loop->iteration }}.</h6>
                            @endif
                            @if (!empty($question->question_image))
                                <div class="mb-2">
                                    <img class="img-fluid" src="{{ asset($question->question_image) }}" alt="">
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
                    @endforeach
                    <div class="text-center" style="width: 100% !important;">
                        <button type="submit" class="btn btn-success btn-lg btn-block text-center">Submit</button>
                    </div>
                </div>
            </form>
        </div>
    </section>
@endsection

@section('script')
    <script>

        $("document").ready(function() {

            $("#demo").trigger('click');
            setTimeout(function() {
                $("#demo").trigger('click');
                console.log('trigerred');
            }, 10);
        });
        // setInterval(function(){
        //     window.location.reload();
        //     window.stop();
        // },100)

        // window.onbeforeunload = function() {
        //     return "Your work will be lost.";
        // };

        function disableBack() {
            window.history.forward();
        }
        setTimeout(disableBack, 0);
        window.onunload = function() {
            null;
        };

        $(function() {
            $(this).bind("contextmenu", function(e) {
                e.preventDefault();
            });
        });

        // Browser Refresh Button Disable
        // setInterval(function(){
        //   window.location.reload();
        //   window.stop();
        // });


        function disableBack() {
            window.history.forward();
        }
        setTimeout(disableBack, 0);
        window.onunload = function() {
            null;
        };


        // Browser Back Button Disable
        document.addEventListener('keydown', (e) => {
            e = e || window.event;
            if (e.keyCode == 116) {
                e.preventDefault();
            }
        });


        window.history.pushState(null, null, window.location.href);
        window.onpopstate = function() {
            window.history.go(1);
        };
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('a').forEach(function(link) {
                link.addEventListener('click', function(event) {
                    event.preventDefault(); // Prevent the default link behavior
                    window.location.href = link.href;
                });
            });
        });

        // window.onbeforeunload = function(event) {
        //     event.preventDefault();
        //     console.log(event)
        //     var message = 'Are you sure you want to leave?';
        //     if (typeof event === 'undefined') {
        //         event = window.event;
        //     }
        //     if (event) {
        //         event.returnValue = message;
        //     }
        //     return message;
        // };

        //object.onbeforeunload = function(){myScript};

        // // slight update to account for browsers not supporting e.which
        // function disableF5(e) { if ((e.which || e.keyCode) == 116) e.preventDefault(); };
        // // To disable f5
        // /!* jQuery < 1.7 *!/
        // $(document).bind("keydown", disableF5);
        // /!* OR jQuery >= 1.7 *!/
        // $(document).on("keydown", disableF5);
        //
        // // To re-enable f5
        // /!* jQuery < 1.7 *!/
        // $(document).unbind("keydown", disableF5);
        // /!* OR jQuery >= 1.7 *!/
        // $(document).off("keydown", disableF5);



        // Get the current time
        // var now = new Date().getTime();

        // // Set the target time 30 minutes from now
        // var targetTime = new Date(now + {{ $exam->minutes }} * 60 * 1000).getTime();

        // // Update the countdown every second
        // var x = setInterval(function() {
        //     var currentTime = new Date().getTime();
        //     var timeRemaining = targetTime - currentTime;

        //     // Calculate minutes and seconds
        //     var minutes = Math.floor((timeRemaining % (1000 * 60 * 60)) / (1000 * 60));
        //     var seconds = Math.floor((timeRemaining % (1000 * 60)) / 1000);

        //     // Add leading zeros to single-digit minutes and seconds
        //     var formattedMinutes = minutes.toString().padStart(2, '0');
        //     var formattedSeconds = seconds.toString().padStart(2, '0');

        //     // Display the countdown
        //     document.getElementById("endTime").innerHTML = formattedMinutes + ":" + formattedSeconds;

        //     // When the countdown reaches zero, alert and clear the interval
        //     if (timeRemaining <= 0) {
        //         clearInterval(x);
        //         document.getElementById('questionForm').submit();
        //         document.getElementById("endTime").innerHTML = "00:00";
        //         //alert("Countdown timer has finished!");
        //     }
        // }, 1000);

        // Check if target time is already stored in local storage

        var storedTargetTime = localStorage.getItem('targetTime');

        var targetTime;
        if (storedTargetTime) {
            targetTime = parseInt(storedTargetTime);
        } else {
            var now = new Date().getTime();
            var examMinutes = {{ $exam->minutes }};
            targetTime = now + (examMinutes * 60 * 1000);

            // Store target time in local storage
            localStorage.setItem('targetTime', targetTime);
        }

        // Update the countdown every second
        var x = setInterval(function() {
            var currentTime = new Date().getTime();
            var timeRemaining = targetTime - currentTime;

            // Calculate minutes and seconds
            var minutes = Math.floor((timeRemaining % (1000 * 60 * 60)) / (1000 * 60));
            var seconds = Math.floor((timeRemaining % (1000 * 60)) / 1000);

            // Add leading zeros to single-digit minutes and seconds
            var formattedMinutes = minutes.toString().padStart(2, '0');
            var formattedSeconds = seconds.toString().padStart(2, '0');

            // Display the countdown
            document.getElementById("endTime").innerHTML = formattedMinutes + ":" + formattedSeconds;

            // When the countdown reaches zero, submit the form and clear the interval


            if (timeRemaining <= 0) {
                localStorage.removeItem('targetTime');
                clearInterval(x);
                document.getElementById('questionForm').submit();
                document.getElementById("endTime").innerHTML = "00:00";
                //alert("Countdown timer has finished!");
            }
        }, 1000);

        // Prevent form submission on page reload
        document.getElementById('questionForm').addEventListener('submit', function(event) {
            // Remove stored target time from local storage when the form is submitted
            localStorage.removeItem('targetTime');
            // event.preventDefault(); // Prevent default form submission behavior
        });




        // Event listener for form submission
    </script>
    {{-- <script>
       // Set the date we're counting down to
       var countDownDate = localStorage.getItem("countDownDate") || new Date().getTime() + 15 * 60 * 1000;

       console.log(countDownDate)

       // Update the count down every 1 second
       var x = setInterval(function () {

           // Get today's date and time
           var now = new Date().getTime();

           // Find the distance between now and the count down date
           var distance = countDownDate - now;

           // Time calculations for hours, minutes and seconds
           var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
           var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
           var seconds = Math.floor((distance % (1000 * 60)) / 1000);

           // Display the result in the element with id="demo"
           document.getElementById("endTime").innerHTML = hours + ":"
               + minutes + ":" + seconds;

           // If the count down is finished, write some text
           if (distance < 0) {
               clearInterval(x);
               document.getElementById("endTime").innerHTML = "EXPIRED";
           }

           // Store the countDownDate in localStorage
           localStorage.setItem("countDownDate", countDownDate);
       }, 1000);
   </script> --}}
@endsection
