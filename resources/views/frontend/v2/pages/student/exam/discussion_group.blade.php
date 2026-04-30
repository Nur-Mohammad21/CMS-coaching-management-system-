@extends('frontend.v2.pages.student.layout.student_layout')
@section('title', 'Discussion Group');
@section('style')
    <style>
        .optionGreenBorder {
            border: 2px solid green
        }

        .optionRedBorder {
            border: 2px solid red
        }

        .result-tab .card {
            border: 2px solid #c55a11;

        }

        .result-tab .card-body {
            padding: 10px !important;
        }

        .result-tab h6 {
            font-size: 20px;
            margin-bottom: 0;
        }

        .result-tab span {
            color: #ff0000;
        }

        .exam-title,
        .exam-result-note {
            color: #000;
            font-weight: bold;
            font-size: 16px;
        }

        .exam-title span,
        .exam-result-note span {
            color: #ff0000;
        }

        .card.merit-position {
            margin-bottom: 20px;
            border: 5px solid #000;
        }

        .card.merit-position .text-left {
            margin-bottom: 20px;
            border: 2px solid blue;
            border-radius: 10px;
            padding: 15px;
        }

        .card.merit-position .text-left h5 {
            font-weight: bold;
        }

        .card.merit-position .text-left h5 span {
            color: #e04831;
        }

        .exam-solution-tab-mobile {
            display: none !important;
        }

        @media only screen and (max-width: 540px) {
            .exam-solution-tab-desktop {
                display: none !important;
            }

            .exam-solution-tab-mobile {
                display: block !important;
            }
        }
    </style>
@endsection
@section('student_content')
    <section class="">
            

        <h1>Coming Soon.....................</h1>
    

    </section>
@endsection



@section('script')
    <script>
        
     

    </script>
@endsection
