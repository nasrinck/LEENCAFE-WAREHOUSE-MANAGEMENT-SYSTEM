@extends('layouts.warehouse')



@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h4 class="fw-bold mb-1">Items</h4>
       
    </div>

    <a href="{{ route('items.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Add New Product
    </a>

</div>


<div class="content-card">

    <div class="d-flex justify-content-between align-items-center mb-4">

       

        <form action="{{ route('items.index') }}" method="GET" class="d-flex">

            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Search barcode or product..."
                   value="{{ $search }}"
                   style="width:260px">

            <button class="btn btn-primary ms-2">
                <i class="bi bi-search"></i>
            </button>

        </form>

    </div>


    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>SL NO</th>
                    <th>BARCODE</th>
                    <th>PRODUCT NAME</th>
                    <th>CATEGORY</th>
                    <th>UNIT</th>
                    <th>AVAILABLE STOCK</th>
                    <th>MINIMUM STOCK</th>
                    <th>ACTION</th>
                </tr>
            </thead>

            <tbody>

                @forelse($products as $key => $product)

                <tr>

                    <td>{{ $products->firstItem() + $key }}</td>

                    <td>{{ $product->barcode }}</td>

                    <td class="fw-semibold">
                        {{ $product->product_name }}
                    </td>

                   <td>
    {{ $product->categoryRelation->category_name ?? $product->category ?? '-' }}
</td>

                    <td>{{ $product->unit }}</td>

                    <td>
    <span class="badge bg-primary">
        {{ number_format($product->available_stock ?? 0, 3) }}
        {{ $product->unit }}
    </span>
</td>


                    <td>{{ $product->minimum_stock }}</td>

                   

                    <td>

                    <a href="{{ route('items.details', $product->id) }}"
   class="btn btn-sm"
   style="background-color: #da2329; color: white; border: 1px solid #e6161d;"
   title="View Batch Details">

    <i class="bi bi-eye"></i>

</a>

                        <a href="{{ route('items.edit', $product->id) }}"
                           class="btn btn-sm btn-outline-primary">

                            <i class="bi bi-pencil"></i>

                        </a>

                        <form action="{{ route('items.destroy', $product->id) }}"
                              method="POST"
                              class="d-inline"
                              onsubmit="return confirm('Are you sure you want to delete this product?')">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash"></i>
                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="8" class="text-center text-muted py-4">
                        No products found.
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-3">
        {{ $products->links('pagination::bootstrap-5') }}
    </div>

</div>

@endsection