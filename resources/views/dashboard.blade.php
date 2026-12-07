@extends('layouts.warehouse')



@section('content')

<div class="mb-4">

    <h4 class="fw-bold">Welcome to CAFELEEN Warehouse</h4>

    <p class="text-muted">
        Manage your warehouse inventory and stock transactions.
    </p>

</div>

<!--

  {{-- TOTAL PRODUCTS --}}
    <div class="row mb-4">

        <div class="col-md-4 col-lg-3">

            <div class="card total-products border-0 shadow-sm">

                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <p class="mb-2">
                                Total Products
                            </p>

                            <h2 class="fw-bold mb-0">
                                {{ $totalProducts }}
                            </h2>

                        </div>

                        <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-3">

                            <i class="bi bi-box-seam fs-3"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
-->



    {{-- DASHBOARD NOTIFICATIONS --}}
<div class="card border-0 shadow-sm mb-4">

    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">

        <div>
            <h5 class="fw-bold mb-1">
                <i class="bi bi-bell text-danger me-2"></i>
                Notification Details
            </h5>

            <small class="text-muted">
                Your latest warehouse alerts
            </small>
        </div>

       <div class="d-flex align-items-center gap-2">

    <span class="badge bg-danger">
        {{ $unreadCount }} Unread
    </span>

    @if($notifications->isNotEmpty())
        <form action="{{ route('notifications.clear-all') }}"
              method="POST"
              onsubmit="return confirm('Are you sure you want to permanently delete all notifications?');">

            @csrf
            @method('DELETE')

            <button type="submit" class="btn btn-sm btn-outline-danger">
                <i class="bi bi-trash me-1"></i>
                Clear All
            </button>

        </form>
    @endif

</div>

    </div>

    <div class="card-body p-0">

        @forelse($notifications as $notification)

            <div class="p-3 border-bottom">

                <div class="d-flex justify-content-between align-items-start">

                    <div class="me-3">

                        <strong class="{{ $notification->read_at ? 'text-muted' : 'text-dark' }}">
                            {{ $notification->data['title'] ?? 'Warehouse Alert' }}
                        </strong>

                        <p class="mb-1 mt-2">
                            {{ $notification->data['message'] ?? 'No notification details available.' }}
                        </p>

                        <small class="text-muted">
                            <i class="bi bi-clock me-1"></i>
                            {{ $notification->created_at->format('d M Y, h:i A') }}
                        </small>




                        @if(!empty($notification->data['product_id']))

    <a href="{{ route('stock-report.product.show', $notification->data['product_id']) }}"
       class="btn btn-sm btn-outline-danger mt-2">

        <i class="bi bi-eye me-1"></i>
        View Product

    </a>

@endif

                    </div>

                    <div>
                        @if(!$notification->read_at)
                            <span class="badge bg-danger">New</span>
                        @else
                            <span class="badge bg-secondary">Read</span>
                        @endif
                    </div>

                </div>

            </div>

        @empty

            <div class="text-center py-5">

                <i class="bi bi-bell-slash fs-1 text-muted"></i>

                <p class="text-muted mt-2 mb-0">
                    No notifications available.
                </p>

            </div>

        @endforelse

    </div>

    <div class="card-footer bg-white text-center py-3">

        <a href="{{ route('notifications.index') }}"
           class="text-decoration-none fw-semibold">

            View All Notifications
            <i class="bi bi-arrow-right ms-1"></i>

        </a>

    </div>

</div>
@endsection
