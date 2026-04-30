@extends('backend.admin.layouts.app')
@section('title', 'Payment Transactions')

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-dark text-white">
            <h4>Transaction History for: {{ $student->fullNameInEnglish }}</h4>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Mobile</th>
                        <th>Amount</th>
                        <th>Transaction ID</th>
                        <th>Due Amount</th>
                        <th>Date</th>
                        <th>Invoice</th>

                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $index => $tx)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $tx->payment_mobile }}</td>
                            <td>{{ number_format($tx->payment_amount, 2) }}</td>
                            <td>{{ $tx->transaction_id }}</td>
                            <td>{{ number_format($tx->due_amount, 2) }}</td>
                            <td>{{ \Carbon\Carbon::parse($tx->created_at)->format('d M Y, h:i A') }}</td>
                            <td>
                                <a href="{{ route('admin.payment.invoice', $tx->id) }}" class="btn btn-sm btn-secondary" target="_blank">
                                    <i class="bi bi-printer"></i> Print
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No transactions found.</td>
                        </tr>
                        
                        
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
