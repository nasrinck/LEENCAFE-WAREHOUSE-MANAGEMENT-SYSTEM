@extends('layouts.warehouse')

@section('content')

<div class="container-fluid">

  <div class="mb-4">     
    <div class="d-flex justify-content-between align-items-center">         
    <h2 class="fw-bold mb-0">Add Unit</h2>
    <button type="button"
            class="btn btn-outline-secondary"
            onclick="history.back()">
        <i class="bi bi-arrow-left me-1"></i>
        Back
    </button>
</div>

<p class="text-muted mb-0">Create a new product measurement unit</p>
</div>


    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('units.store') }}" method="POST">

                @csrf

                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Unit Name <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="unit_name"
                           class="form-control"
                           placeholder="Example: KG, PCS, LTR"
                           value="{{ old('unit_name') }}"
                           required>

                    @error('unit_name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror

                </div>

                <div class="mb-3">
    <label class="form-label">Short Name</label>
    <input type="text" name="short_name" class="form-control"
           value="{{ old('short_name') }}" required>
</div>

            
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-1"></i> Save Unit
                </button>

                <a href="{{ route('units.index') }}" class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>
    </div>

</div>

@endsection