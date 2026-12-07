@extends('layouts.warehouse')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h2 class="fw-bold">Edit Category</h2>
        <p class="text-muted">Update category information</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('categories.update', $category->id) }}" method="POST">

                @csrf
                @method('PUT')

               <div class="mb-3">
    <label class="form-label">Category</label>
    <input type="text"
           name="category_name"
           class="form-control"
           value="{{ old('category_name', $category->category_name) }}"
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
           value="{{ old('category_code', $category->category_code) }}"
           required>
    @error('category_code')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-1"></i> Update Category
                </button>

                <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>
    </div>

</div>

@endsection