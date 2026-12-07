@extends('layouts.warehouse')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold mb-1">Stock In Details</h2>

            <p class="text-muted mb-0">
                Complete information about received stock
            </p>

        </div>

        <a href="{{ route('stock-report.index') }}"
           class="btn btn-light border">

            <i class="bi bi-arrow-left"></i>
            Back to Report

        </a>

    </div>


    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">

            <h5 class="fw-bold mb-0">
                Stock In Transaction
            </h5>

        </div>


        <div class="card-body p-4">

            <div class="row g-4">

                <div class="col-md-6">

                    <label class="text-muted small">Reference Number</label>

                    <h6 class="fw-semibold">
                        {{ $stockIn->reference_no }}
                    </h6>

                </div>


                <div class="col-md-6">

                    <label class="text-muted small">Transaction Date</label>

                    <h6 class="fw-semibold">
                        {{ $stockIn->created_at->format('d M Y, h:i A') }}
                    </h6>

                </div>


                <div class="col-md-6">

                    <label class="text-muted small">Barcode</label>

                    <h6 class="fw-semibold">
                        {{ $stockIn->product->barcode ?? '-' }}
                    </h6>

                </div>


                <div class="col-md-6">

                    <label class="text-muted small">Product Name</label>

                    <h6 class="fw-semibold">
                        {{ $stockIn->product->product_name ?? '-' }}
                    </h6>

                </div>


                <div class="col-md-6">

                    <label class="text-muted small">Supplier</label>

                    <h6 class="fw-semibold">
                        {{ $stockIn->supplier->supplier_name ?? '-' }}
                    </h6>

                </div>


                <div class="col-md-6">

                    <label class="text-muted small">Quantity Received</label>

                    <h6 class="fw-semibold text-success">
                        +{{ number_format($stockIn->quantity, 3) }}
                        {{ $stockIn->product->unit ?? '' }}
                    </h6>

                </div>


                <div class="col-md-6">

                    <label class="text-muted small">Expiry Date</label>

                    <h6 class="fw-semibold">

                        {{ $stockIn->expiry_date
                            ? \Carbon\Carbon::parse($stockIn->expiry_date)->format('d M Y')
                            : 'No expiry date' }}

                    </h6>

                </div>


                <div class="col-md-6">

                    <label class="text-muted small">Recorded At</label>

                    <h6 class="fw-semibold">
                        {{ $stockIn->created_at->format('d M Y, h:i A') }}
                    </h6>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection