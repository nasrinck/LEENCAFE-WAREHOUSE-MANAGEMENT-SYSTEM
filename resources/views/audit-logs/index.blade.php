@extends('layouts.warehouse')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Audit Logs</h2>
            <p class="text-muted mb-0">Track activities performed in the warehouse system.</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form method="GET" action="{{ route('audit-logs.index') }}" class="mb-4">
                <div class="input-group">
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search action, module or description..."
                        value="{{ $search }}"
                    >

                    <button type="submit" class="btn btn-danger">
                        Search
                    </button>

                    <a href="{{ route('audit-logs.index') }}" class="btn btn-outline-secondary">
                        Clear
                    </a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Date & Time</th>
                            <th>User</th>
                            <th>Action</th>
                            <th>Module</th>
                            <th>Description</th>
                            <th>IP Address</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($logs as $log)
                            <tr>
                                <td>{{ $loop->iteration + ($logs->currentPage() - 1) * $logs->perPage() }}</td>

                                <td>{{ $log->created_at?->format('d-m-Y h:i A') }}</td>

                                <td>{{ $log->user?->name ?? 'System' }}</td>

                                <td>{{ $log->action }}</td>

                                <td>{{ $log->module }}</td>

                                <td>{{ $log->description }}</td>

                                <td>{{ $log->ip_address ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    No audit records found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $logs->links() }}
            </div>

        </div>
    </div>

</div>

@endsection