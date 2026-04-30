@extends('backend.admin.layouts.app')
@section('title',$title)
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card bg-dark text-white border shadow text-center">
                    <div class="card-body">
                        <h1>{{ $title }}</h1>
                    </div>
                </div>
            </div>
        </div>
        <div class="row"> 
            <div class="col-12">
                <form action="{{ route('admin.pdf.updatepdf') }}" method="post" enctype="multipart/form-data" class="card border shadow">
                    @csrf
                    <div class="card-header text-white bg-dark">
                        <h3 class="header-title d-inline">{{ $title }}</h3>
                        <a href="{{ route('admin.pdf.index') }}" class="btn btn-danger btn-sm float-end"><i class="mdi mdi-arrow-left"></i> Go Back</a>
                        <button type="submit" class="btn btn-success btn-sm d-inline-block float-end" style="margin-right: 10px;">
                            <i class="mdi mdi-content-save"></i> Update Pdf
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="col-md-12">
                            <table class="table table-striped table-bordered border border-dark">
                                <tr>
                                  
                                    <th>Name</th>
                                    <th>Pdf</th>
                                </tr>
                                <tbody id="myTable">
                                <tr>
                                    <td id="examsLink">
                                        <input type="text" class="form-control" name="name" id="name" value="{{ $pdf->name }}" placeholder="Pdf Name">
                                    </td>
                                    <input type="hidden" name="pdf_id" value="{{ $pdf->id }}">
                                    <td>
                                        {{-- <input type="text" name="published_link" id="selectPdfLink" class="form-control" value="{{ $pdf->published_link }}"> --}}
                                        <input type="file" name="published_link">
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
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