@extends('layouts.warehouse')

@section('content')

<div class="container-fluid">

    {{-- Page Heading --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Product Batch Details</h2>
           
        </div>

        <a href="{{ route('items.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to Items
        </a>
    </div>

    {{-- Product Information --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <small class="text-muted">Product Name</small>
                    <h5 class="fw-bold mb-0">{{ $item->product_name }}</h5>
                </div>

                <div class="col-md-4 mb-3">
                    <small class="text-muted">Barcode</small>
                    <h5 class="fw-bold mb-0">{{ $item->barcode }}</h5>
                </div>

                <div class="col-md-4 mb-3">
                    <small class="text-muted">Total Remaining Quantity</small>
                    <h5 class="fw-bold mb-0">
                        {{ number_format((float) $batches->sum('quantity_remaining'), 3) }}
                    </h5>
                </div>
            </div>
        </div>
    </div>

    {{-- Batch-wise Expiry Details --}}
    <div class="card shadow-sm border-0">
       

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Stock-In Date</th>
                            <th>Reference No.</th>
                            <th>Supplier</th>
                            <th>Expiry Date</th>
                            <th>Received Quantity</th>
                            <th>Remaining Quantity</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($batches as $index => $batch)
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    {{ $batch->stockIn?->created_at?->format('d M Y') ?? '-' }}
                                </td>

                                <td>
                                    {{ $batch->stockIn?->reference_no ?? '-' }}
                                </td>

                                <td>
                                    {{ $batch->supplier?->supplier_name ?? '-' }}
                                </td>

                                <td>
                                    @if($batch->expiry_date)
                                        {{ \Carbon\Carbon::parse($batch->expiry_date)->format('d M Y') }}
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>
                                    {{ number_format((float) $batch->quantity_received, 3) }}
                                </td>

                                <td class="fw-semibold">
                                    {{ number_format((float) $batch->quantity_remaining, 3) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                    No stock batch records found for this product.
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