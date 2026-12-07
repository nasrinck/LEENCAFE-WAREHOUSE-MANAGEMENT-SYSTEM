@extends('layouts.warehouse')

@section('content')

<div class="container-fluid">

    {{-- Page Heading --}}
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="fw-bold mb-1">Stock Out Details</h2>
           
        </div>

        <a href="{{ route('stock-out-report.index') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to Report
        </a>
    </div>

    {{-- Reference Details --}}
    <div class="card shadow-sm border-0 mb-3">
        <div class="card-body">
            <div class="row">

                <div class="col-md-6">
                    <p class="text-muted mb-1">Reference Number</p>
                    <h5 class="fw-bold">
                        {{ $stockOuts->first()->reference_no }}
                    </h5>
                </div>

                <div class="col-md-6">
                    <p class="text-muted mb-1">Date</p>
                    <h5 class="fw-bold">
                        {{ $stockOuts->first()->created_at->format('d M Y') }}
                    </h5>
                </div>

            </div>
        </div>
    </div>

    {{-- Stock Out Details Table --}}
    <div class="card shadow-sm border-0">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">Issued Products</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Product Name</th>
                            <th>Barcode</th>
                            <th>Supplier</th>
                            <th>Batch Expiry Date</th>
                            <th>Stock Out Quantity</th>
                        </tr>
                    </thead>

                    <tbody>

                        @php
                            $rowNumber = 1;
                        @endphp

                        @foreach($stockOuts as $stockOut)

                            @foreach($stockOut->batches as $batch)

                                <tr>
                                    <td>{{ $rowNumber++ }}</td>

                                    <td class="fw-semibold">
                                        {{ $stockOut->product->product_name ?? '—' }}
                                    </td>

                                    <td>
                                        {{ $stockOut->product->barcode ?? '—' }}
                                    </td>

                                    <td>
                                        {{ $batch->stockBatch->supplier->supplier_name
                                            ?? $batch->stockBatch->supplier->name
                                            ?? '—' }}
                                    </td>

                                    <td>
                                        @if($batch->stockBatch && $batch->stockBatch->expiry_date)
                                            {{ \Carbon\Carbon::parse($batch->stockBatch->expiry_date)->format('d M Y') }}
                                        @else
                                            —
                                        @endif
                                    </td>

                                    <td>
                                        <span class="badge bg-danger">
                                            {{ number_format($batch->quantity, 3) }}
                                        </span>
                                    </td>
                                </tr>

                            @endforeach

                        @endforeach

                        @if($stockOuts->isEmpty())
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    No Stock Out details found.
                                </td>
                            </tr>
                        @endif

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>

@endsection