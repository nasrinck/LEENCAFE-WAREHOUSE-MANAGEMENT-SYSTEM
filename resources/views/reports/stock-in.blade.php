@extends('layouts.warehouse')

@section('content')

<div class="container-fluid">

    {{-- Page Heading --}}
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Stock In Report</h2>
        <p class="text-muted mb-0">
            View stock received from suppliers.
        </p>
    </div>

    {{-- Search --}}
    <div class="card shadow-sm border-0 mb-3">
        <div class="card-body">
            <form action="{{ route('stock-in-report.index') }}" method="GET">
                <div class="row g-2">

                    <div class="col-md-6">
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Search by Reference No."
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-md-auto">
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-search me-1"></i> Search
                        </button>
                    </div>

                    <div class="col-md-auto">
                        <a href="{{ route('stock-in-report.index') }}"
                           class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Stock In Report Table --}}
    <div class="card shadow-sm border-0">
       <!--
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">Stock In History</h5>
        </div>
-->
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th style="width: 60px;">#</th>
                            <th>Reference No.</th>
                            <th>Date</th>
                            <th>Total Products</th>
                            <th style="width: 120px;">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($stockIns as $index => $stockIn)

                            <tr>
                                <td>
                                    {{ $stockIns->firstItem() + $index }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $stockIn->reference_no }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($stockIn->stock_date)->format('d M Y') }}
                                </td>

                                <td>
                                    <span class="badge bg-danger">
                                        {{ $stockIn->total_products }}
                                    </span>
                                </td>

                                <td>
                                    <a href="{{ route('stock-report.stock-in.show', $stockIn->reference_no) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                    No Stock In records found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-3">
                {{ $stockIns->links() }}
            </div>

        </div>
    </div>

</div>

@endsection