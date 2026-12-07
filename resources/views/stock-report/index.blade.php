@extends('layouts.warehouse')



@section('content')
<!--
<style>
    /* STOCK REPORT PAGE */

    .stock-report-page {
        color: #24344d;
    }

    .stock-report-page .page-heading h2 {
        color: #172b4d !important;
        font-weight: 700;
    }

    .stock-report-page .page-heading p {
        color: #687386 !important;
    }

    /* All cards */
    .stock-report-page .card {
        background: #ffffff !important;
        color: #24344d !important;
        border: 1px solid #e5eaf1 !important;
        border-radius: 10px;
        overflow: hidden;
    }

    .stock-report-page .card-header {
        background: #ffffff !important;
        color: #24344d !important;
        border-bottom: 1px solid #e5eaf1;
    }

    .stock-report-page .card-body {
        background: #ffffff !important;
        color: #24344d !important;
    }

    /* Total Products */
    .stock-report-page .total-products {
        background: #ffffff !important;
    }

    .stock-report-page .total-products p {
        color: #687386 !important;
    }

    .stock-report-page .total-products h2 {
        color: #172b4d !important;
    }

    /* Section headings */
    .stock-report-page .history-heading {
        color: #24344d !important;
        font-weight: 700;
    }

    /* Tables */
    .stock-report-page .table {
        background: #ffffff !important;
        color: #34445c !important;
        margin-bottom: 0;
        --bs-table-bg: #ffffff;
        --bs-table-color: #34445c;
        --bs-table-hover-bg: #f5f8fc;
        --bs-table-hover-color: #24344d;
    }

    .stock-report-page .table thead th {
        background: #f1f5fa !important;
        color: #34445c !important;
        font-weight: 600;
        font-size: 13px;
        padding: 15px;
        border-bottom: 1px solid #dfe6ef;
        white-space: nowrap;
    }

    .stock-report-page .table tbody td {
        background: #ffffff !important;
        color: #34445c !important;
        padding: 14px;
        vertical-align: middle;
        font-size: 14px;
    }

    .stock-report-page .table tbody tr:hover td {
        background: #f5f8fc !important;
    }

    .stock-report-page .table .text-success {
        color: #198754 !important;
    }

    .stock-report-page .table .text-danger {
        color: #dc3545 !important;
    }

    /* Buttons */
    .stock-report-page .btn-outline-primary {
        color: #1769d2;
        border-color: #1769d2;
    }

    .stock-report-page .btn-outline-primary:hover {
        background: #1769d2;
        color: #ffffff;
    }

    /* Pagination */
    .stock-report-page .pagination {
        margin-bottom: 0;
    }

    .stock-report-page .page-link {
        color: #1769d2;
    }

    .stock-report-page .page-item.active .page-link {
        background: #1769d2;
        border-color: #1769d2;
        color: #ffffff;
    }
</style>
-->

<div class="stock-report-page">

    {{-- PAGE HEADING --}}
    <div class="page-heading mb-4">

        <h2 class="mb-1">Stock Report</h2>

        <p class="mb-0">
            View warehouse stock transactions and reports
        </p>

    </div>

<!--
    {{-- TOTAL PRODUCTS --}}
    <div class="row mb-4">

        <div class="col-md-4 col-lg-3">

            <div class="card total-products border-0 shadow-sm">

                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <p class="mb-2">
                                Total Products
                            </p>

                            <h2 class="fw-bold mb-0">
                                {{ $totalProducts }}
                            </h2>

                        </div>

                        <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-3">

                            <i class="bi bi-box-seam fs-3"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
-->

    {{-- STOCK IN HISTORY --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header py-3">

            <h5 class="history-heading mb-0">

                <i class="bi bi-box-arrow-in-down text-success me-2"></i>

                Stock In History

            </h5>

        </div>


        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

 <thead>
    <tr>
        <th>Date</th>
        <th>Barcode</th>
        <th>Product Name</th>
        <th>Current Stock</th>
        <th>View</th>
    </tr>
</thead>


                   <tbody>
    @forelse($stockIns as $stockIn)
        <tr>
            <td>
                {{ $stockIn->created_at->format('d M Y') }}
            </td>

            <td>
                {{ $stockIn->product->barcode ?? '-' }}
            </td>

            <td class="fw-semibold">
                {{ $stockIn->product->product_name ?? '-' }}
            </td>

            <td class="fw-semibold text-success">
                {{ number_format($stockIn->product->available_stock ?? 0, 3) }}
                {{ $stockIn->product->unit ?? '' }}
            </td>

            <td>
                @if($stockIn->product)
                    <a href="{{ route('stock-report.product.show', $stockIn->product->id) }}"
                       class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-eye"></i> View
                    </a>
                @else
                    -
                @endif
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="5" class="text-center py-4 text-muted">
                No Stock In transactions found.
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


    {{-- STOCK OUT HISTORY --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header py-3">

            <h5 class="history-heading mb-0">

                <i class="bi bi-box-arrow-up text-danger me-2"></i>

                Stock Out History

            </h5>

        </div>


        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                   <thead>
    <tr>
        <th>Date</th>
        <th>Barcode</th>
        <th>Product Name</th>
        <th>Current Stock</th>
        <th>View</th>
    </tr>
</thead>


                   <tbody>
    @forelse($stockOuts as $stockOut)
        <tr>
            <td>
                {{ $stockOut->created_at->format('d M Y') }}
            </td>

            <td>
                {{ $stockOut->product->barcode ?? '-' }}
            </td>

            <td class="fw-semibold">
                {{ $stockOut->product->product_name ?? '-' }}
            </td>

            <td class="fw-semibold text-success">
                {{ number_format($stockOut->product->available_stock ?? 0, 3) }}
                {{ $stockOut->product->unit ?? '' }}
            </td>

            <td>
                @if($stockOut->product)
                    <a href="{{ route('stock-report.product.show', $stockOut->product->id) }}"
                       class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-eye"></i> View
                    </a>
                @else
                    -
                @endif
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="5" class="text-center py-4 text-muted">
                No Stock Out transactions found.
            </td>
        </tr>
    @endforelse
</tbody>

                </table>

            </div>


            <div class="mt-3">

                {{ $stockOuts->links() }}

            </div>

        </div>

    </div>

</div>

@endsection