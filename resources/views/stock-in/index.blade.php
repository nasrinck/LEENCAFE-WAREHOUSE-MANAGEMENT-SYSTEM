@extends('layouts.warehouse')

@section('content')

<div class="container-fluid">

    {{-- Page Heading --}}

<div class="d-flex justify-content-between align-items-center mb-4">   
      <div>   
      <h2 class="fw-bold mb-1">Stock In</h2>        
       <p class="text-muted mb-0">View and manage stock received from suppliers.</p>    
</div>

<div class="d-flex gap-2 align-items-center">

   

    <a href="{{ route('stock-in.deleted') }}" class="btn btn-dark">
        <i class="bi bi-trash me-1"></i>
        Deleted Stock In
    </a>

    <a href="{{ route('stock-in.create') }}" class="btn btn-danger">
        <i class="bi bi-plus-lg me-1"></i>
        ADD STOCK IN
    </a>
<!--
     <button type="button"
            class="btn btn-outline-secondary"
            onclick="history.back()">
        <i class="bi bi-arrow-left me-1"></i>
        Back
    </button>
-->
</div>
</div>

<!--
    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
-->


{{-- Search Stock In --}}
<div class="card shadow-sm border-0 mb-3">
    <div class="card-body">
        <form action="{{ route('stock-in.index') }}" method="GET">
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
                    <a href="{{ route('stock-in.index') }}"
                       class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>


    {{-- Stock In Table --}}
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th style="width: 60px;">#</th>
                            <th>Reference No.</th>
                            <th>Date</th>
                            <th>Total Products</th>
                            <th style="width: 180px;">Action</th>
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
                                    <div class="d-flex gap-2">

    {{-- EDIT STOCK IN --}}
    <a href="{{ route('stock-in.edit', $stockIn->reference_no) }}"
       class="btn btn-sm btn-outline-primary">
        <i class="bi bi-pencil"></i> Edit
    </a>

    {{-- DELETE STOCK IN --}}
    <form action="{{ route('stock-in.destroy', $stockIn->reference_no) }}"
          method="POST"
          onsubmit="return confirm('Are you sure you want to delete this entire Stock In entry?')">

        @csrf
        @method('DELETE')

        <button type="submit" class="btn btn-sm btn-outline-danger">
            <i class="bi bi-trash"></i> Delete
        </button>

    </form>

</div>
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

            {{-- Pagination --}}
            <div class="mt-3">
                {{ $stockIns->links() }}
            </div>

        </div>
    </div>

</div>

@endsection
