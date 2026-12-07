@extends('layouts.warehouse')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h2 class="fw-bold">Edit Unit</h2>
        <p class="text-muted">Update unit information</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('units.update', $unit->id) }}" method="POST">

                @csrf
                @method('PUT')

                
<div class="mb-3">
    <label class="form-label">Unit Name</label>
    <input type="text" name="unit_name" class="form-control"
           value="{{ old('unit_name', $unit->unit_name) }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Short Name</label>
    <input type="text" name="short_name" class="form-control"
           value="{{ old('short_name', $unit->short_name) }}" required>
</div>


                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-1"></i> Update Unit
                </button>

                <a href="{{ route('units.index') }}" class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>
    </div>

</div>

@endsection