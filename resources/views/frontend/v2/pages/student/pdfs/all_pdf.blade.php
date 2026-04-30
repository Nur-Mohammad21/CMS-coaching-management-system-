@extends('frontend.v2.pages.student.layout.student_layout')
@section('title', $type)
@section('student_content')
<style>
    .disabled {
        pointer-events: none;
        opacity: 0.6;
        /* You can adjust the opacity to make it appear visually disabled */
    }

    @media screen and (max-width: 750px) {
        .moboleTitle {
            width: 40%;
            text-align: justify !important;
        }
    }

</style>
<div class="bg-primary">
    <h2 class="text-center text-white mt-5" style="margin: auto !important;">{{ $type }} </h2>
</div>
@if ($pdfs->count() > 0)
<div class="table-responsive border-0 overflow-y-hidden">
    <table class="table mb-0 text-nowrap table-centered table-hover">
        <thead class="table-light">
            <tr>
                <th scope="col">
                    #SL
                </th>
                <th scope="col">Pdf File Name</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pdfs as $pdf)
            <tr>
                <td>
                    <span>{{ $loop->iteration }}</span>
                </td>
                <td>
                    <p class="justify-content-center moboleTitle">{{ $pdf->title }}</p>
                    <a id="pdfview{{ $pdf->id }}" href="{{ url($pdf->pdf) }}" title="View" class="btn btn-primary btn-sm">
                        View
                    </a>
                    <a id="modalContent{{ $pdf->id }}" href="{{ $pdf->pdf ? asset($pdf->pdf) : '' }}" title="Download" download class="btn btn-secondary btn-sm" target="_blank">
                        Download
                    </a>
                </td>

                {{-- <td>
                            <a href="{{ $pdf->pdf ? asset($pdf->pdf) : '' }}" title="Download" download class="btn btn-secondary btn-sm" target="_blank">
                View
                </a>
                <a href="{{ route('student.pdf.show',$pdf->id) }}" title="View" class="btn btn-primary btn-sm" target="_blank">
                    Download
                </a>
                </td> --}}
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            {!! $pdfs->links() !!}
        </tfoot>
    </table>
</div>
@else
<div class="row my-5">
    <div class="col-md-12">
        <h1 class="text-center">No Pdf Found</h1>
    </div>
</div>
@endif
@endsection

@section('script')

<script>
    $(document).on("click", "[id^=modalContent]", function(event) {
        $(this).css('background-color', '#852d2d'); // 
        $(this).addClass('disabled');
    });


    $(document).on("click", "[id^=pdfview]", function(event) {
        $(this).css('background-color', '#852d2d'); // 
        $(this).addClass('disabled');
    });

</script>

@endsection
