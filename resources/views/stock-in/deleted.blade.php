@extends('layouts.warehouse')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-1">Deleted Stock In</h2>
            <p class="text-muted mb-0">
                View and restore deleted Stock In entries.
            </p>
        </div>

        <a href="{{ route('stock-in.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Back to Stock In
        </a>

    </div>
<!--
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
-->
    <div class="card shadow-sm border-0">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">Deleted Stock In History</h5>
        </div>

        <div class="card-body">

    {{-- Search Deleted Stock In --}}
    <form action="{{ route('stock-in.deleted') }}" method="GET" class="mb-4">

        <div class="row g-2">

            <div class="col-md-5">
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Search by Reference No."
                    value="{{ $search ?? '' }}"
                >
            </div>

            <div class="col-md-auto">
                <button type="submit" class="btn btn-danger">
                    <i class="bi bi-search me-1"></i>
                    Search
                </button>
            </div>

            <div class="col-md-auto">
                <a href="{{ route('stock-in.deleted') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>
                    Clear
                </a>
            </div>

        </div>

    </form>

    <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Reference No.</th>
                            <th>Supplier</th>
                            <th>Deleted Date</th>
                            <th>Total Products</th>
                            
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($stockIns as $index => $stockIn)

                            <tr>

                                <td>{{ $stockIns->firstItem() + $index }}</td>

                                <td class="fw-semibold">
                                    {{ $stockIn->reference_no }}
                                </td>

                                <td>
                                    {{ $suppliers[$stockIn->supplier_id]->supplier_name ?? 'Supplier unavailable' }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($stockIn->deleted_date)->format('d M Y') }}
                                </td>

                                <td>
                                    <span class="badge bg-secondary">
                                        {{ $stockIn->total_products }}
                                    </span>
                                </td>


                                <!--
                                <td>
                                    <form action="{{ route('stock-in.restore', $stockIn->reference_no) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to restore this Stock In entry?')">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="btn btn-sm btn-success">
                                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                                            Restore
                                        </button>

                                    </form>

                                </td>
                                -->
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                    No deleted Stock In records found.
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
