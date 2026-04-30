@extends('backend.admin.pages.setting.all_setting')
@section('setting_title',$title)
@section('setting_content')
    <div class="row">
        <div class="col-md-12">
            <form class="form-horizontal" action="{{ route('admin.setting.update') }}" method="post"
                  enctype="multipart/form-data">
                @csrf
                <div class="card">
                    <div class="card-header">
                        <h3 class="d-inline-block">Your content</h3>
                        <button class="btn btn-dark float-end" type="submit">Update Now</button>
                    </div>
                    <div class="card-body">
                        <div class="mb-4">
                            <label for="">Manual Payment Information</label>
                            <input type="hidden" name="types[]" value="manual_payment">
                            <textarea name="manual_payment" class="form-control" id="manualPayment" rows="7">{!! get_setting('manual_payment') !!}</textarea>
                        </div>

                    </div> <!-- end card-body -->
                </div> <!-- end card-->
            </form>
        </div> <!-- end col -->
    </div>
@endsection

@section('script')
    <script>
        ClassicEditor
            .create(document.querySelector('#manualPayment'))
            .catch(error => {
                console.error(error);
            });
    </script>
@endsection
