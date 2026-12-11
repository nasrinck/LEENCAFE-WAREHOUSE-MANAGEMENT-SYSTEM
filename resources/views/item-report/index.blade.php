@extends('layouts.warehouse')

@section('content')

{{-- Page Heading --}}

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h4 class="fw-bold mb-1">Item Report</h4>
       
    </div>

    <a href="{{ route('item-report.export', ['search' => $search]) }}"
       class="btn btn-success">

        <i class="bi bi-file-earmark-excel"></i>
        Export Excel

    </a>

</div>


<div class="content-card">

    {{-- Search Section --}}

    <div class="d-flex justify-content-between align-items-center mb-4">

        <form action="{{ route('item-report.index') }}"
              method="GET"
              class="d-flex gap-2">

            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Search product name or barcode..."
                   value="{{ $search }}"
                   style="width: 300px;">

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-search"></i>
                Search
            </button>

            @if($search)

                <a href="{{ route('item-report.index') }}"
                   class="btn btn-outline-secondary">

                    <i class="bi bi-x-lg"></i>
                    Clear

                </a>

            @endif

        </form>

    </div>


    {{-- Product Table --}}

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>SL NO</th>
                    <th>BARCODE</th>
                    <th>PRODUCT NAME</th>
                    <th>AVAILABLE QUANTITY</th>
                    <th>UNIT</th>
                    <th>CATEGORY</th>
                </tr>
            </thead>

            <tbody>

                @forelse($products as $key => $product)

                <tr>

                    <td>
                        {{ $products->firstItem() + $key }}
                    </td>

                    <td>
                        {{ $product->barcode }}
                    </td>

                    <td class="fw-semibold">
                        {{ $product->product_name }}
                    </td>

                    <td>

                        <span class="badge bg-primary">

                            {{ number_format($product->available_stock ?? 0, 3) }}

                        </span>

                    </td>

                    <td>
                        {{ $product->unitRelation->unit_name ?? $product->unit ?? '-' }}
                    </td>

                    <td>
                        {{ $product->categoryRelation->category_name ?? $product->category ?? '-' }}
                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="6"
                        class="text-center text-muted py-4">

                        No products found.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    {{-- Pagination --}}

    <div class="d-flex justify-content-between align-items-center mt-3">

        <div class="text-muted small">

            Showing {{ $products->firstItem() ?? 0 }}
            to {{ $products->lastItem() ?? 0 }}
            of {{ $products->total() }} products

        </div>

        <div>
            {{ $products->links('pagination::bootstrap-5') }}
        </div>

    </div>

</div>

@endsection