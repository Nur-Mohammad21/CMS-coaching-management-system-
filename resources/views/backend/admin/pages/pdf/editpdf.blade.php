@extends('backend.admin.layouts.app')
@section('title','Add PDF')
@section('content')
    <!-- Start Content-->
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 mt-3">
                <div class="card border border-secondary">
                    <div class="card-body">
                        @include('backend.admin.components.main.pdf_tabs')
                    </div>
                </div>
            </div>
            <div class="col-8 mx-auto mt-3">
                <form action="{{ route('admin.pdf.pdfupdate') }}" method="post" class="card border border-secondary mt-3" enctype="multipart/form-data">
                    @csrf
                    <div class="card-header">
                        <h4>Edit pdf lecture Notes For <span class="fw-bolder text-uppercase">{{ $pdf->type }}</span></h4>
                        <p><code class="fw-bolder text-danger"> Accept Only File Type PDF *</code></p>
                    </div>
                    <div class="card-body">
                        <div class="" id="addRowHere">
                            <div class="row mb-2">
                                <div class="col-lg-3">
                                    <input type="number" name="serial" class="form-control" required placeholder="Serial *" value="{{ $pdf->serial }}">
                                </div>
                                <div id="examsLink" class="col-lg-4">
                                    <input type="text" name="title" required class="form-control" placeholder="Pdf Title *" value="{{ $pdf->title }}">
                                </div>
                                <div class="col-lg-4">
                                    <input type="text" id="selectPdfLink" required name="published_link"  class="form-control" placeholder="PDF Link *" value="{{ $pdf->published_link }}">
                                    <input type="hidden" name="pdf_id" value="{{ $pdf->id }}">
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button class="btn btn-dark" type="submit">Submit</button>
                    </div>
                </form>
            </div><!-- end col-->
        </div>
        <!-- end row-->
    </div> <!-- container -->
@endsection

@section('script')
    <script>

        $(document).on('focusout', '#selectPdfLink', function() {
            const selectLinks = $(this).val();
            $.ajax({
                url: 'admin/pdf/link/check/edit',
                type: 'get',
                data: {
                    selectLinks: selectLinks,
                },
                success: function(data) {
                    $('#examsLink').html(data);
                },
            });
        });



    </script>
@endsection
