@extends('backend.admin.layouts.app')
@section('title', $title)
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
                <div class="card border shadow">
                    <div class="card-header text-white bg-dark">
                        <h4 class="d-inline-block">Question Lists</h4>
                        <a href="{{ route('admin.pdf.create') }}" class="btn btn-primary float-end">Create Pdf</a>
                    </div>
                    <div class="card-body">
                        <table id="dataTableBtn"
                            class="table border border-dark table-bordered table-striped dt-responsive nowrap w-100 text-dark">
                            <thead>
                                <tr>
                                    <th>#SL</th>
                                    <th>Created Date</th>
                                    <th>Pdf Name</th>
                                    <th>Pdf Link</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pdfs as $pdf)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $pdf->created_at->format('d-M-Y') }}<br><span class="text-primary">
                                                {{ $pdf->created_at->format('h:i:s a') }}</td>
                                        <td>{{ $pdf->name }}</td>
                                        <td>
                                            <span class="d-inline-block text-dark">{{ $pdf->published_link }}</span>
                                        </td>
                                        <td class="">
                                            @if(isset($pdf->pdf))
                                            <a href="{{ url($pdf->pdf) }}" class="btn btn-sm btn-primary">View Pdf</a>
                                            @endif
                                            <a href="{{ route('admin.pdf.edit', $pdf->id) }}"
                                                class="btn btn-sm btn-success">Edit</a>
                                            <a onclick="deleteData({{ $pdf->id }})"
                                                class="btn btn-sm btn-danger">Delete</a>
                                            <form action="{{ route('admin.pdf.delete.main.pdf', $pdf->id) }}"
                                                id="delete-form-{{ $pdf->id }}" method="post" class="d-none">
                                                @csrf
                                                @method('GET')
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
