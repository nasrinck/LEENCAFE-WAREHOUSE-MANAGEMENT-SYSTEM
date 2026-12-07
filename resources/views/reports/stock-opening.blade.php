@extends('layouts.warehouse')

@section('content')

<div class="container-fluid">

    {{-- Page Heading --}}
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Stock Opening Report</h2>
        <p class="text-muted mb-0">
            View all opening stock records.
        </p>
    </div>

    {{-- Report Table --}}
    <div class="card shadow-sm border-0">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">Opening Stock History</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>Barcode</th>
                            <th>Product Name</th>
                            <th>Opening Stock Quantity</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($stockOpenings as $index => $opening)

                            <tr>
                                <td>{{ $stockOpenings->firstItem() + $index }}</td>

                                <td>
                                    {{ \Carbon\Carbon::parse($opening->opening_date)->format('d M Y') }}
                                </td>

                                <td>{{ $opening->product->barcode ?? '-' }}</td>

                                <td class="fw-semibold">
                                    {{ $opening->product->product_name ?? '-' }}
                                </td>

                                <td>
                                    <span class="badge bg-danger">
                                        {{ $opening->opening_quantity }}
                                    </span>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                    No Opening Stock records found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-3">
                {{ $stockOpenings->links() }}
            </div>

        </div>
    </div>

</div>

@endsection