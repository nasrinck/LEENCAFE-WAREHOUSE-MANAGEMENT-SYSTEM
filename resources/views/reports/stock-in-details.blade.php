@extends('layouts.warehouse')

@section('content')

<div class="container-fluid">

    {{-- Page Heading --}}
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="fw-bold mb-1">Stock In Details</h2>
            
        </div>

        <a href="{{ route('stock-in-report.index') }}"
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
                        {{ $stockIns->first()->reference_no }}
                    </h5>
                </div>

                <div class="col-md-6">
                    <p class="text-muted mb-1">Date</p>
                    <h5 class="fw-bold">
                        {{ $stockIns->first()->created_at->format('d M Y') }}
                    </h5>
                </div>

            </div>
        </div>
    </div>

    {{-- Stock In Details Table --}}
    <div class="card shadow-sm border-0">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">Received Products</h5>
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
                            <th>Expiry Date</th>
                            <th>Stock In Quantity</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($stockIns as $index => $stockIn)

                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td class="fw-semibold">
                                    {{ $stockIn->product->product_name ?? '—' }}
                                </td>

                                <td>
                                    {{ $stockIn->product->barcode ?? '—' }}
                                </td>

                                <td>
                                    {{ $stockIn->supplier->supplier_name
                                        ?? $stockIn->supplier->name
                                        ?? '—' }}
                                </td>

                                <td>
                                    @if($stockIn->expiry_date)
                                        {{ \Carbon\Carbon::parse($stockIn->expiry_date)->format('d M Y') }}
                                    @else
                                        —
                                    @endif
                                </td>

                                <td>
                                    <span class="badge bg-danger">
                                        {{ number_format($stockIn->quantity, 3) }}
                                    </span>
                                </td>
                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>

@endsection