@extends('layouts.warehouse')

@section('content')

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif
<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h4 class="fw-bold mb-1">Suppliers</h4>
        
    </div>

    <a href="{{ route('suppliers.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Add New Supplier
    </a>

</div>


<div class="content-card">

    <div class="d-flex justify-content-between align-items-center mb-4">

        

        <form action="{{ route('suppliers.index') }}" method="GET" class="d-flex">

            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Search supplier..."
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
                    <th>SUPPLIER NAME</th>
                    <th>CONTACT PERSON</th>
                    <th>PHONE</th>
                    <th>EMAIL</th>
                    <th>STATUS</th>
                    <th>ACTION</th>
                </tr>
            </thead>

            <tbody>

                @forelse($suppliers as $key => $supplier)

                <tr>

                    <td>{{ $suppliers->firstItem() + $key }}</td>

                    <td class="fw-semibold">
                        {{ $supplier->supplier_name }}
                    </td>

                    <td>{{ $supplier->contact_person ?? '-' }}</td>

                    <td>{{ $supplier->phone }}</td>

                    <td>{{ $supplier->email ?? '-' }}</td>

                    <td>
                        @if($supplier->status)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </td>

                    <td>

                        <a href="{{ route('suppliers.edit', $supplier->id) }}"
                           class="btn btn-sm btn-outline-primary">

                            <i class="bi bi-pencil"></i>

                        </a>

                        <form action="{{ route('suppliers.destroy', $supplier->id) }}"
                              method="POST"
                              class="d-inline"
                              onsubmit="return confirm('Are you sure you want to delete this supplier?')">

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
                    <td colspan="7" class="text-center text-muted py-4">
                        No suppliers found.
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-3">
        {{ $suppliers->links('pagination::bootstrap-5') }}
    </div>

</div>

@endsection
