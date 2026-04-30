@extends('backend.admin.layouts.app')
@section('title',$title)
@section('content')
<div class="caaontent-page">


    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card bg-dark text-white border shadow text-center">
                    <div class="card-body">
                        <h1>Student Device Control</h1>
                        {{-- <p>Create A New Exam With All Settings</p> --}}
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-danger btn-sm"> Back</a>
                    </div>
                </div>
            </div>
        </div>

        <input type="hidden" name="_token" value="BRKHWbwpv8TpitlPVDmJLzJ0aKQahfylhWGHkY8s" autocomplete="off">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-dark text-white">
                        Student Information
                    </div>
                    <div class="card-body">
                        <div class="mb-2">
                            <label for="email">Email Address</label>
                            <input type="email" class="form-control" id="email" name="email" value="" placeholder="Input Email Name For Increase Device Controll">
                        </div>
                    </div>
                </div>
            </div>

            <div class="container">
                <div class="row">
                    <div class="card-header text-center bg-dark text-white">
                        Login Info
                    </div>
                    <div>
                        <div class="row" id="deviceInfo">
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">   
                <div class="card">
                    <div class="card-header text-center bg-dark text-white">
                        Student Info
                    </div>
                    <div id="userInfo">   
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')

<script>

function deleteDevice(id) {
        event.preventDefault();
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('device-form-' + id).submit();
            }
        })
    }

    $(document).on('blur', '#email', function(e) {
        e.preventDefault();
        const email = $(this).val(); // Get the value of the input field
        const url = "{{ route('admin.check.divice.email') }}"; // Clean URL without query parameters
        $.ajax({
            url: url, // The URL remains clean
            type: "get"
            , data: {
                'email': email
            , }
            , success: function(data) {
                // $("#videoComments").html(''); // Clear existing comments
                $("#deviceInfo").html(data.deviceInfo); // Add new comments
                $("#userInfo").html(data.info); // Add new comments
                $("#showCouponInfo").html(data.message); // Add new comments
                // $('#collapseFive').collapse('show');
            }
            , error: function(err) {
                let error = err.responseJSON;
                $.each(error.errors, function(key, error) {
                    $(".submit_button").prop("type", "submit");
                    $(".error_" + key + "").html(error[0]);
                });
            }
        });
    });


    $(document).on('submit', '#deviceLimitation', function(e) {
        e.preventDefault();
        const url = $(this).attr('action');
        $.ajax({
            url: url
            , type: 'post'
            , data: new FormData(this)
            , contentType: false
            , cache: false
            , processData: false
            , success: function(data) {
                $("#deviceInfo").html(data.deviceInfo); // Add new comments
                $("#userInfo").html(data.info); // Add new comments
                $("#showCouponInfo").html(data.message); // Add new comments
            }
            , error: function(err) {
                let error = err.responseJSON;
                $.each(error.errors, function(key, error) {
                    $('.submit_button').prop('type', 'submit');
                    $('.error_' + key + '').html(error[0]);
                });
            }
        });
    });



   

</script>

@endsection
