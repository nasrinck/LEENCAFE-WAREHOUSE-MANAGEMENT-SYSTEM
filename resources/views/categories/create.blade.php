@extends('layouts.warehouse')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h2 class="fw-bold">Add Category</h2>
        <p class="text-muted">Create a new product category</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('categories.store') }}" method="POST">

                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Category Name <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="category_name"
                           class="form-control"
                           placeholder="Enter category name"
                           value="{{ old('category_name') }}"
                           required>

                    @error('category_name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
    <label class="form-label">Category Code</label>
    <input type="text"
           name="category_code"
           class="form-control"
           value="{{ old('category_code') }}"
           required>
    @error('category_code')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-1"></i> Save Category
                </button>

                <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>
    </div>

</div>

@endsection