@extends('layouts.warehouse')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Units</h2>
            <p class="text-muted mb-0">Manage product measurement units</p>
        </div>

        <a href="{{ route('units.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Add Unit
        </a>
    </div>
<!--
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
-->
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form action="{{ route('units.index') }}" method="GET" class="mb-4">
                <div class="row">
                    <div class="col-md-5">
                        <div class="input-group">

                            <input type="text"
                                   name="search"
                                   class="form-control"
                                   placeholder="Search unit..."
                                   value="{{ request('search') }}">

                            <button class="btn btn-primary" type="submit">
                                <i class="bi bi-search"></i> Search
                            </button>

                        </div>
                    </div>
                </div>
            </form>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

    <thead>
        <tr>
            <th>Name</th>
            <th>Short Name</th>
            <th>Edit</th>
            <th>Delete</th>
        </tr>
    </thead>

    <tbody>
        @forelse($units as $unit)
            <tr>
                <td>{{ $unit->unit_name }}</td>

                <td>{{ $unit->short_name }}</td>

                <td>
                    <a href="{{ route('units.edit', $unit->id) }}"
                       class="btn btn-sm btn-primary">
                        <i class="bi bi-pencil-square"></i> Edit
                    </a>
                </td>

                <td>
                    <form action="{{ route('units.destroy', $unit->id) }}"
                          method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this unit?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-sm btn-danger">
                            <i class="bi bi-trash"></i> Delete
                        </button>

                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-center">No units found.</td>
            </tr>
        @endforelse
    </tbody>

</table>
            </div>

            <div class="mt-3">
                {{ $units->links() }}
            </div>

        </div>
    </div>

</div>

@endsection
