@extends('layouts.warehouse')



@section('content')

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<div class="mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <h4 class="fw-bold mb-0">Add New Supplier</h4>

        <button type="button"
                class="btn btn-outline-secondary"
                onclick="history.back()">
            <i class="bi bi-arrow-left me-1"></i>
            Back
        </button>
    </div>

    <p class="text-muted mb-0">Enter supplier information below.</p>
</div>


<div class="content-card">

    <form action="{{ route('suppliers.store') }}" method="POST">

        @csrf

        <div class="row">

            <div class="col-md-6 mb-3">

                <label class="form-label">Supplier Name *</label>

                <input type="text"
                       name="supplier_name"
                       class="form-control"
                       value="{{ old('supplier_name') }}"
                       placeholder="Enter supplier name"
                       required>

                @error('supplier_name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

            </div>


            <div class="col-md-6 mb-3">

                <label class="form-label">Contact Person</label>

                <input type="text"
                       name="contact_person"
                       class="form-control"
                       value="{{ old('contact_person') }}"
                       placeholder="Enter contact person">

            </div>


            <div class="col-md-6 mb-3">

                <label class="form-label">Phone Number *</label>

                <input type="text"
                       name="phone"
                       class="form-control"
                       value="{{ old('phone') }}"
                       placeholder="Enter phone number"
                       required>

                @error('phone')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

            </div>


            <div class="col-md-6 mb-3">

                <label class="form-label">Email Address</label>

                <input type="email"
                       name="email"
                       class="form-control"
                       value="{{ old('email') }}"
                       placeholder="Enter email address">

                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

            </div>


            <div class="col-md-12 mb-3">

                <label class="form-label">Address</label>

                <textarea name="address"
                          class="form-control"
                          rows="3"
                          placeholder="Enter supplier address">{{ old('address') }}</textarea>

            </div>

        </div>


        <div class="d-flex justify-content-end gap-2 mt-3">

            <a href="{{ route('suppliers.index') }}"
               class="btn btn-light border">

                Cancel

            </a>

            <button type="submit" class="btn btn-primary">

                <i class="bi bi-check-lg"></i> Save Supplier

            </button>

        </div>

    </form>

</div>

@endsection