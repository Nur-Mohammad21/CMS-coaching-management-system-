@extends('backend.admin.layouts.app')
@section('title', 'Student Admission')
@section('content')

    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card bg-dark text-white border shadow text-center">
                    <div class="card-body">
                        <h1 class="mb-3">Student Admission</h1>
                    </div>
                </div>
            </div>
        </div>
        


        <div class="container mt-4">
            <h2>Admission List</h2>

            <a href="{{route('showBack.admission')}}">Add New Student</a>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>SN</th>
                            <th>Branch</th>
                            <th>Name (Eng)</th>
                            <th>Name (Bng)</th>
                            {{-- <th>DOB</th> --}}
                            <th>Father</th>
                            {{-- <th>Mother</th> --}}
                            <th>Course</th>
                            <th>Institution</th>
                            <th>Contact Number</th>
                            <th>Payment Status</th>
                            <th>Due Amount</th>
                            <th>Approval Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($admissions as $key => $student)
                            <tr>
                                <td>{{ $admissions->firstItem() + $key }}</td>
                                <td>{{ $student->branchName }}</td>
                                <td>{{ $student->fullNameInEnglish }}</td>
                                <td>{{ $student->fullNameInBangla }}</td>
                                {{-- <td>{{ \Carbon\Carbon::parse($student->dob)->format('d M Y') }}</td> --}}
                                <td>{{ $student->fatherName }}</td>
                                {{-- <td>{{ $student->motherName }}</td> --}}
                                <td>{{ ucfirst($student->course_name) }}</td>
                                <td>{{ $student->institution }}</td>
                                <td>{{ $student->contactNumHome }}</td>
                                <td>
                                    @if($student->due_amount == 0)
                                        <span class="badge bg-success">Paid</span>
                                    @else
                                        <span class="badge bg-danger">Due</span>
                                    @endif
                                </td>
                                <td>{{ $student->due_amount }}</td>
                                <td>
                                    @if($student->is_approve == 1)
                                        <span class="badge bg-success">Approved</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @endif
                                </td>
                                
                                
                                
                                <td>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            @if($student->is_approve == 0)
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('admission.approve', $student->id) }}">Accept Approval</a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item text-danger" href="{{ route('admission.reject', $student->id) }}">Reject Approval</a>
                                                </li>
                                            @endif
                                            <li>
                                                <a class="dropdown-item" href="{{ route('admission.transaction.view', $student->id) }}">View Payment Transaction</a>
                                            </li>
                                            @if($student->due_amount > 0)
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('admission.payment.add', $student->id) }}">Add Payment</a>
                                                </li>
                                            @endif

                                            <li>
                                                <form action="{{ route('admission.destroy', $student->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this admission?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item text-danger">Delete</button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                                
                                
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center">No admissions found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $admissions->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
@endsection
