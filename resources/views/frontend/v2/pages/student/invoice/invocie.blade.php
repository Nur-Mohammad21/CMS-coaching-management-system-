@extends('frontend.v2.pages.student.layout.student_layout')
@section('title', $title)
@section('student_content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
               <div class="card-body table-responsive">


                   {{-- <table class="table table-hover table-bordered table-striped">
                       <thead>
                           <tr>
                               <th>#SL</th>
                               <th>Invoice Id</th>
                               <th>Course Name</th>
                               <th>Payment Id</th>
                               <th>Payment Method</th>
                               <th>Payment At</th>
                               <th>View Invoice</th>
                           </tr>
                       </thead>
                       <tbody>
                           @foreach($invoices as $invoice)
                               <tr>
                                   <td>{{ $loop->iteration }}</td>
                                   <td>{{ $invoice->unique_id ?? 'Unique Id'}}</td>
                                   <td>{{ $invoice->course->title ?? 'Course Name'}}</td>
                                   <td>{{ $invoice->payment->unique_id ?? 'Unique Id'}}</td>
                                   <td>{{ $invoice->payment->method ?? "Payment method"}}</td>
                                   <td>{{ $invoice->payment->created_at->format('d-m-y H:s a')}}</td>
                                   <td>
                                       <a href="{{ route('student.invoice.details',$invoice->id) }}" class="btn btn-primary btn-sm"><i class="mdi mdi-eye"></i></a>
                                      <a href="" class="btn btn-primary btn-sm"><i class="mdi mdi-download"></i></a>
                                   </td>
                               </tr>
                           @endforeach
                       </tbody>
                   </table> --}}

                  




                   @foreach($invoices as $invoice)
                   <table class="table table-hover table-striped" style="border: 3px solid black;">
                    <thead >
                        <tr style="border: 3px solid black;">
                            <th>Serial No : {{ $loop->iteration }}</th>
                           
                        </tr>
                        <tr style="border: 3px solid black;">
                            <th> <span class="text-danger"> Course Name : </span>{{ $invoice->course->title ?? 'Course Name'}} </th>
                           
                        </tr>
                        <tr style="border: 3px solid black;">
                            <th> <span class="text-danger"> Course Expired Date : </span>{{ $invoice->course->course_duration ?? ''}} </th>
                           
                        </tr>
                        <tr>
                            <th>
                               
                               <span class="text-danger">Payment Number : </span> {{ $invoice->payment->number ?? 'Payment Number'}} <br> 
                               <span class="text-danger">Transition ID : </span> {{ $invoice->payment->transition_id ?? 'Transition ID'}} <br> 
                               <span class="text-danger">Payment Method :</span> {{ $invoice->payment->method ?? "Payment method"}}  <br>
                               <span class="text-danger">Payment at : </span> {{ $invoice->payment->created_at->format('d-m-y / h:s a')}} <br> 
                                <div style="text-align: center;">
                               <a href="{{ route('student.invoice.details',$invoice->id) }}" class="btn btn-success text-center mt-3">View Invoice </a>
                            </div>
                            </th>
                        </tr>
                    </thead>
                </table>

                @endforeach
                





               </div>
            </div>
        </div>
    </div>
@endsection
