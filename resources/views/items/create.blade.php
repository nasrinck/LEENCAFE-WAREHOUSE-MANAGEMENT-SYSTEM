@extends('layouts.warehouse')



@section('content')

<div class="mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <h4 class="fw-bold mb-0">Add New Product</h4>

        <button type="button"
                class="btn btn-outline-secondary"
                onclick="history.back()">
            <i class="bi bi-arrow-left me-1"></i>
            Back
        </button>
    </div>

    <p class="text-muted mb-0">Enter the product details below.</p>
</div>

<div class="content-card">

    <form action="{{ route('items.store') }}" method="POST">

        @csrf

        <div class="row">

            <div class="col-md-6 mb-3">

                <label class="form-label">Product Barcode *</label>

                <input type="text"
                       name="barcode"
                       class="form-control"
                       value="{{ old('barcode') }}"
                       placeholder="Scan or enter barcode"
                       required
                       autofocus>

                @error('barcode')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

            </div>


            <div class="col-md-6 mb-3">

                <label class="form-label">Product Name *</label>

                <input type="text"
                       name="product_name"
                       class="form-control"
                       value="{{ old('product_name') }}"
                       placeholder="Enter product name"
                       required>

                @error('product_name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

            </div>


            <div class="col-md-6 mb-3">
    <label class="form-label fw-semibold">
        Category <span class="text-danger">*</span>
    </label>

    <div class="input-group">
        <select name="category_id" id="category_id" class="form-select" required>
            <option value="">Select Category</option>

            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->category_name }}
                </option>
            @endforeach
        </select>

        <button type="button" class="btn btn-outline-primary"
                data-bs-toggle="modal" data-bs-target="#addCategoryModal">
            <i class="bi bi-plus-lg"></i>
        </button>
    </div>

    @error('category_id')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>



<div class="col-md-6 mb-3">
    <label class="form-label fw-semibold">
        Unit <span class="text-danger">*</span>
    </label>

    <div class="input-group">
        <select name="unit_id" id="unit_id" class="form-select" required>
            <option value="">Select Unit</option>

            @foreach($units as $unit)
                <option value="{{ $unit->id }}"
                    {{ old('unit_id') == $unit->id ? 'selected' : '' }}>
                    {{ $unit->unit_name }}
                </option>
            @endforeach
        </select>

        <button type="button" class="btn btn-outline-primary"
                data-bs-toggle="modal" data-bs-target="#addUnitModal">
            <i class="bi bi-plus-lg"></i>
        </button>
    </div>

    @error('unit_id')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>


            <div class="col-md-6 mb-3">

                <label class="form-label">Alert Quantity *</label>

                <input type="number"
                       name="minimum_stock"
                       class="form-control"
                       value="{{ old('minimum_stock', 0) }}"
                       min="0"
                       required>

            </div>


            <div class="col-md-12 mb-3">

                <label class="form-label">Description</label>

                <textarea name="description"
                          class="form-control"
                          rows="3"
                          placeholder="Product description">{{ old('description') }}</textarea>

            </div>

        </div>


        <div class="d-flex justify-content-end gap-2 mt-3">

            <a href="{{ route('items.index') }}" class="btn btn-light border">
                Cancel
            </a>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg"></i> Save Product
            </button>

        </div>

    </form>

</div>


{{-- Add Category Modal --}}
<div class="modal fade" id="addCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Add New Category</h5>
                <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form id="quickCategoryForm">
                    <div class="mb-3">
                        <label class="form-label">Category Name *</label>
                        <input type="text" name="category_name"
                               class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Category Code *</label>
                        <input type="text" name="category_code"
                               class="form-control" required>
                    </div>

                    <div id="categoryError" class="text-danger mb-2"></div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i> Save Category
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>


{{-- Add Unit Modal --}}
<div class="modal fade" id="addUnitModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Add New Unit</h5>
                <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form id="quickUnitForm">
                    <div class="mb-3">
                        <label class="form-label">Unit Name *</label>
                        <input type="text" name="unit_name"
                               class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Short Name *</label>
                        <input type="text" name="short_name"
                               class="form-control" required>
                    </div>

                    <div id="unitError" class="text-danger mb-2"></div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i> Save Unit
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>




<script>
document.addEventListener('DOMContentLoaded', function () {

    // Quick Add Category
    document.getElementById('quickCategoryForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        const form = this;
        const errorBox = document.getElementById('categoryError');
        errorBox.innerHTML = '';

        try {
            const response = await fetch("{{ route('categories.quick-store') }}", {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: new FormData(form)
            });

            const data = await response.json();

            if (!response.ok) {
                throw data;
            }

            const option = new Option(data.name, data.id, true, true);
            document.getElementById('category_id').add(option);

            bootstrap.Modal.getInstance(
                document.getElementById('addCategoryModal')
            ).hide();

            form.reset();
            alert(data.message);

        } catch (error) {
            if (error.errors) {
                errorBox.innerHTML = Object.values(error.errors).flat().join('<br>');
            } else {
                errorBox.textContent = error.message || 'Unable to add category.';
            }
        }
    });


    // Quick Add Unit
    document.getElementById('quickUnitForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        const form = this;
        const errorBox = document.getElementById('unitError');
        errorBox.innerHTML = '';

        try {
            const response = await fetch("{{ route('units.quick-store') }}", {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: new FormData(form)
            });

            const data = await response.json();

            if (!response.ok) {
                throw data;
            }

            const option = new Option(data.name, data.id, true, true);
            document.getElementById('unit_id').add(option);

            bootstrap.Modal.getInstance(
                document.getElementById('addUnitModal')
            ).hide();

            form.reset();
            alert(data.message);

        } catch (error) {
            if (error.errors) {
                errorBox.innerHTML = Object.values(error.errors).flat().join('<br>');
            } else {
                errorBox.textContent = error.message || 'Unable to add unit.';
            }
        }
    });

});
</script>

@endsection