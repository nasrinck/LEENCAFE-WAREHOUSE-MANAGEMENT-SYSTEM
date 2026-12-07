@extends('layouts.warehouse')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-1">Notifications</h2>
            <p class="text-muted mb-0">
                Minimum stock and expired product alerts
            </p>
        </div>

        <form action="{{ route('notifications.read-all') }}"
              method="POST">

            @csrf

            <button type="submit" class="btn btn-outline-primary">
                <i class="bi bi-check2-all"></i>
                Mark All as Read
            </button>

        </form>

    </div>


    <div class="card border-0 shadow-sm">

        <div class="card-body">

            @forelse($notifications as $notification)

                <div class="d-flex justify-content-between align-items-center
                            border-bottom py-3">

                    <div class="d-flex gap-3 align-items-start">

                        @if($notification->data['alert_type'] === 'minimum_stock')

                            <i class="bi bi-exclamation-triangle-fill
                                      text-warning fs-3"></i>

                        @else

                            <i class="bi bi-calendar-x-fill
                                      text-danger fs-3"></i>

                        @endif


                        <div>

                            <h6 class="fw-bold mb-1">

                                {{ $notification->data['title'] }}

                                @if(!$notification->read_at)
                                    <span class="badge bg-primary ms-2">
                                        New
                                    </span>
                                @endif

                            </h6>

                            <p class="text-muted mb-1">
                                {{ $notification->data['message'] }}
                            </p>

                            @if(isset($notification->data['available_stock']))

                                <small class="text-muted">
                                    Available:
                                    {{ number_format($notification->data['available_stock'], 3) }}
                                    |
                                    Minimum:
                                    {{ number_format($notification->data['minimum_stock'], 3) }}
                                </small>

                            @endif

                            @if(isset($notification->data['expiry_date']))

                                <small class="text-muted d-block">
                                    Expiry Date:
                                    {{ \Carbon\Carbon::parse($notification->data['expiry_date'])->format('d M Y') }}
                                </small>

                                <small class="text-muted d-block">
                                    Remaining Quantity:
                                    {{ number_format($notification->data['remaining_quantity'], 3) }}
                                </small>

                            @endif

                            <small class="text-muted d-block mt-1">
                                {{ $notification->created_at->format('d M Y, h:i A') }}
                            </small>

                        </div>

                    </div>


                    @if(!$notification->read_at)

                        <form action="{{ route('notifications.read', $notification->id) }}"
                              method="POST">

                            @csrf

                            <button class="btn btn-sm btn-outline-primary"
                                    type="submit">

                                Mark as Read

                            </button>

                        </form>

                    @endif

                </div>

            @empty

                <div class="text-center py-5">

                    <i class="bi bi-bell-slash text-muted fs-1"></i>

                    <h5 class="mt-3">No Notifications</h5>

                    <p class="text-muted mb-0">
                        You currently have no stock alerts.
                    </p>

                </div>

            @endforelse

            <div class="mt-3">
                {{ $notifications->links() }}
            </div>

        </div>

    </div>

</div>

@endsection