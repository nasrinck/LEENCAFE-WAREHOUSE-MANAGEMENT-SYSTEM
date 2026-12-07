@extends('layouts.warehouse')

@section('content')

<div class="container-fluid">

    {{-- PAGE HEADING --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Product Details</h2>
            <p class="text-muted mb-0">Complete stock information and transaction history</p>
        </div>
              
        <a href="{{ url()->previous() }}" class="btn btn-secondary">
    <i class="bi bi-arrow-left"></i> Back
</a>
        
        
    </div>

    {{-- PRODUCT INFORMATION --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header">
            <h5 class="mb-0 fw-bold">Product Information</h5>
        </div>

        <div class="card-body">
            <div class="row">

                <div class="col-md-4 mb-3">
                    <small class="text-muted">Barcode</small>
                    <h6 class="fw-bold">{{ $product->barcode ?? '-' }}</h6>
                </div>

                <div class="col-md-4 mb-3">
                    <small class="text-muted">Product Name</small>
                    <h6 class="fw-bold">{{ $product->product_name ?? '-' }}</h6>
                </div>

                <div class="col-md-4 mb-3">
                    <small class="text-muted">Category</small>
                    <h6 class="fw-bold">
                        {{ $product->categoryRelation->category_name ?? $product->category ?? '-' }}
                    </h6>
                </div>

                <div class="col-md-4 mb-3">
                    <small class="text-muted">Unit</small>
                    <h6 class="fw-bold">
                        {{ $product->unitRelation->name ?? $product->unit ?? '-' }}
                    </h6>
                </div>

                <div class="col-md-4 mb-3">
                    <small class="text-muted">Minimum Stock</small>
                    <h6 class="fw-bold">
                        {{ number_format($product->minimum_stock ?? 0, 3) }}
                    </h6>
                </div>

                <div class="col-md-4 mb-3">
                    <small class="text-muted">Current Available Stock</small>
                    <h5 class="fw-bold text-success">
                        {{ number_format($product->available_stock ?? 0, 3) }}
                        {{ $product->unitRelation->short_name ?? $product->unit ?? '' }}
                    </h5>
                </div>

                <div class="col-md-4 mb-3">
    <small class="text-muted">Status</small>
    <div>
        @if($product->status == 1)
            <span class="badge bg-success">Active</span>
        @else
            <span class="badge bg-danger">Inactive</span>
        @endif
    </div>
</div>

                <div class="col-md-8 mb-3">
                    <small class="text-muted">Description</small>
                    <h6 class="fw-bold">{{ $product->description ?? '-' }}</h6>
                </div>

            </div>
        </div>
    </div>

    {{-- STOCK IN HISTORY --}}
    <div class="card shadow-sm mb-4">

        <div class="card-header">
            <h5 class="mb-0 fw-bold">Stock In History</h5>
        </div>

        <div class="card-body table-responsive">

            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Reference No</th>
                        <th>Supplier</th>
                        <th>Purchase Quantity</th>
                        <th>Expiry Date</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($stockIns as $stockIn)
                        <tr>
                            <td>{{ $stockIn->created_at?->format('d M Y') ?? '-' }}</td>

                            <td>{{ $stockIn->reference_no ?? '-' }}</td>

                            <td>{{ $stockIn->supplier->supplier_name ?? '-' }}</td>

                            <td class="fw-semibold">
                                {{ number_format($stockIn->quantity ?? 0, 3) }}
                            </td>

                            <td>
                                {{ $stockIn->expiry_date
                                    ? \Carbon\Carbon::parse($stockIn->expiry_date)->format('d M Y')
                                    : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                No Stock In records found for this product.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

    {{-- STOCK OUT HISTORY --}}
    <div class="card shadow-sm mb-4">

        <div class="card-header">
            <h5 class="mb-0 fw-bold">Stock Out History</h5>
        </div>

        <div class="card-body table-responsive">

            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Stock Out Quantity</th>
                        <th>Batch Details</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($stockOuts as $stockOut)
                        <tr>
                            <td>{{ $stockOut->created_at?->format('d M Y') ?? '-' }}</td>

                            <td class="fw-semibold">
                                {{ number_format($stockOut->quantity ?? 0, 3) }}
                            </td>

                            <td>
                                @forelse($stockOut->batches as $allocation)
                                    <div class="mb-1">
                                        <strong>Quantity:</strong>
                                        {{ number_format($allocation->quantity ?? 0, 3) }}

                                        @if($allocation->stockBatch)
                                            <br>
                                            <small class="text-muted">
                                                <strong>Expiry:</strong>
                                                {{ $allocation->stockBatch->expiry_date
                                                    ? \Carbon\Carbon::parse($allocation->stockBatch->expiry_date)->format('d M Y')
                                                    : 'No expiry date' }}
                                            </small>
                                        @endif
                                    </div>
                                @empty
                                    -
                                @endforelse
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted py-4">
                                No Stock Out records found for this product.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

</div>

@endsection