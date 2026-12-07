@extends('layouts.warehouse')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold">Deleted Products</h4>
        <p class="text-muted">View and restore deleted products.</p>
    </div>

    <a href="{{ route('items.index') }}" class="btn btn-light border">
        <i class="bi bi-arrow-left"></i> Back to Items
    </a>
</div>

<div class="content-card">
<!--
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
-->
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Barcode</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Unit</th>
                    <th>Deleted Date</th>
                    <th>Action</th>
                    
                </tr>
            </thead>

            <tbody>

                @forelse($products as $product)

                    <tr>
                        <td>{{ $loop->iteration + ($products->currentPage() - 1) * $products->perPage() }}</td>

                        <td>{{ $product->barcode }}</td>

                        <td>{{ $product->product_name }}</td>

                        <td>{{ $product->categoryRelation->category_name ?? $product->category ?? '-' }}</td>

                        <td>{{ $product->unitRelation->unit_name ?? $product->unit ?? '-' }}</td>

                        <td>
                            {{ $product->deleted_at->format('d-m-Y h:i A') }}
                        </td>
                        

                        
                        <td>
                            <form action="{{ route('items.restore', $product->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Are you sure you want to restore this product?')">

                                @csrf
                                @method('PATCH')

                                <button type="submit" class="btn btn-sm btn-success">
                                    <i class="bi bi-arrow-counterclockwise"></i>
                                    Restore
                                </button>

                            </form>
                        </td>
                        
                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="bi bi-trash fs-3 d-block mb-2"></i>
                            No deleted products found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>
    </div>

    <div class="mt-3">
        {{ $products->links() }}
    </div>

</div>

@endsection