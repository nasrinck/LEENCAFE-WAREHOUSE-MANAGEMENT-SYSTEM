@extends('layouts.warehouse')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h2 class="fw-bold mb-1">Stock Adjustment Report</h2>
       
    </div>

    {{-- Stock Adjustment History --}}
    <div class="card shadow-sm border-0">
       
    <!--
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">Stock Adjustment History</h5>
        </div>
-->
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th style="width: 60px;">#</th>
                            <th>Date</th>
                            <th>Barcode</th>
                            <th>Product Name</th>
                            <th>Adjustment Type</th>
                            <th>Quantity</th>
                            <th>Reason</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($adjustments as $index => $adjustment)

                            <tr>
                                <td>{{ $adjustments->firstItem() + $index }}</td>

                                <td>
                                    {{ $adjustment->adjustment_date->format('d M Y') }}
                                </td>

                                <td>{{ $adjustment->product->barcode ?? '-' }}</td>

                                <td class="fw-semibold">
                                    {{ $adjustment->product->product_name ?? '-' }}
                                </td>

                                <td>
                                    @if($adjustment->adjustment_type == 'increase')
                                        <span class="badge bg-success">
                                            Increase (+)
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            Decrease (-)
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    {{ number_format((float) $adjustment->quantity, 3) }}
                                </td>

                                <td>{{ $adjustment->reason }}</td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                    No Stock Adjustment records found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-3">
                {{ $adjustments->links() }}
            </div>

        </div>
    </div>

</div>

@endsection