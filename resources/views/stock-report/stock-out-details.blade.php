@extends('layouts.warehouse')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold mb-1">Stock Out Details</h2>

            <p class="text-muted mb-0">
                Complete information about issued stock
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
                Stock Out Transaction
            </h5>

        </div>


        <div class="card-body p-4">

            <div class="row g-4">

                <div class="col-md-6">

                    <label class="text-muted small">Transaction ID</label>

                    <h6 class="fw-semibold">
                        {{ $stockOut->id }}
                    </h6>

                </div>


                <div class="col-md-6">

                    <label class="text-muted small">Transaction Date</label>

                    <h6 class="fw-semibold">
                        {{ $stockOut->created_at->format('d M Y, h:i A') }}
                    </h6>

                </div>


                <div class="col-md-6">

                    <label class="text-muted small">Barcode</label>

                    <h6 class="fw-semibold">
                        {{ $stockOut->product->barcode ?? '-' }}
                    </h6>

                </div>


                <div class="col-md-6">

                    <label class="text-muted small">Product Name</label>

                    <h6 class="fw-semibold">
                        {{ $stockOut->product->product_name ?? '-' }}
                    </h6>

                </div>


                <div class="col-md-6">

                    <label class="text-muted small">Stock Out Quantity</label>

                    <h6 class="fw-semibold text-danger">
                        -{{ number_format($stockOut->quantity, 3) }}
                        {{ $stockOut->product->unit ?? '' }}
                    </h6>

                </div>


                <div class="col-md-6">

                    <label class="text-muted small">Recorded At</label>

                    <h6 class="fw-semibold">
                        {{ $stockOut->created_at->format('d M Y, h:i A') }}
                    </h6>

                </div>

            </div>


            <hr class="my-4">


            <h6 class="fw-bold mb-3">
                Batch Deduction Details
            </h6>


            <div class="table-responsive">

                <table class="table table-bordered align-middle">

                    <thead class="table-light">

                        <tr>

                            <th>Batch ID</th>
                            <th>Supplier</th>
                            <th>Expiry Date</th>
                            <th>Quantity Deducted</th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($stockOut->batches as $outBatch)

                            <tr>

                                <td>
                                    {{ $outBatch->stockBatch->id ?? '-' }}
                                </td>

                                <td>
                                    {{ $outBatch->stockBatch->supplier->supplier_name ?? '-' }}
                                </td>

                                <td>

                                    {{ $outBatch->stockBatch && $outBatch->stockBatch->expiry_date
                                        ? \Carbon\Carbon::parse($outBatch->stockBatch->expiry_date)->format('d M Y')
                                        : 'No expiry date' }}

                                </td>

                                <td class="fw-semibold">
                                    {{ number_format($outBatch->quantity, 3) }}
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="4"
                                    class="text-center text-muted">

                                    No batch details found.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection