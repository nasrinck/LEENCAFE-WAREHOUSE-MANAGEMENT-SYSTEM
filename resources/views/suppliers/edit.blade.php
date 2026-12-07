@extends('layouts.warehouse')



@section('content')

<div class="mb-4">

    <h4 class="fw-bold">Edit Supplier</h4>

    <p class="text-muted">Update supplier information.</p>

</div>


<div class="content-card">

    <form action="{{ route('suppliers.update', $supplier->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="row">

            <div class="col-md-6 mb-3">

                <label class="form-label">Supplier Name *</label>

                <input type="text"
                       name="supplier_name"
                       class="form-control"
                       value="{{ old('supplier_name', $supplier->supplier_name) }}"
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
                       value="{{ old('contact_person', $supplier->contact_person) }}">

            </div>


            <div class="col-md-6 mb-3">

                <label class="form-label">Phone Number *</label>

                <input type="text"
                       name="phone"
                       class="form-control"
                       value="{{ old('phone', $supplier->phone) }}"
                       required>

            </div>


            <div class="col-md-6 mb-3">

                <label class="form-label">Email Address</label>

                <input type="email"
                       name="email"
                       class="form-control"
                       value="{{ old('email', $supplier->email) }}">

                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

            </div>


            <div class="col-md-12 mb-3">

                <label class="form-label">Address</label>

                <textarea name="address"
                          class="form-control"
                          rows="3">{{ old('address', $supplier->address) }}</textarea>

            </div>


            <div class="col-md-6 mb-3">

                <label class="form-label">Status</label>

                <select name="status" class="form-select" required>

                    <option value="1" {{ $supplier->status ? 'selected' : '' }}>
                        Active
                    </option>

                    <option value="0" {{ !$supplier->status ? 'selected' : '' }}>
                        Inactive
                    </option>

                </select>

            </div>

        </div>


        <div class="d-flex justify-content-end gap-2 mt-3">

            <a href="{{ route('suppliers.index') }}"
               class="btn btn-light border">

                Cancel

            </a>

            <button type="submit" class="btn btn-primary">

                Update Supplier

            </button>

        </div>

    </form>

</div>

@endsection