<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>LEENCAFE | Warehouse Management</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

    {{-- NAVBAR --}}
    <nav class="app-header navbar navbar-expand bg-body">

        <div class="container-fluid">

            <ul class="navbar-nav">

                <li class="nav-item">
                    <a class="nav-link"
                       data-lte-toggle="sidebar"
                       href="#"
                       role="button">
                        <i class="bi bi-list"></i>
                    </a>
                </li>

                <li class="nav-item d-none d-md-block">
                    <span class="nav-link fw-semibold">
                        @yield('page-title')
                    </span>
                </li>

            </ul>

            <ul class="navbar-nav ms-auto">



               
                {{-- NOTIFICATIONS --}}

                @php
                    $unreadCount = auth()->user()->unreadNotifications()->count();

                    $recentNotifications = auth()->user()
                        ->notifications()
                        ->latest()
                        ->take(5)
                        ->get();
                @endphp
<!--
                <li class="nav-item dropdown">

                    <a class="nav-link position-relative"
                       href="#"
                       data-bs-toggle="dropdown">

                        <i class="bi bi-bell fs-5"></i>

                        @if($unreadCount > 0)
                            <span class="badge bg-danger">
                                {{ $unreadCount }}
                            </span>
                        @endif

                    </a>

                    <div class="dropdown-menu dropdown-menu-end shadow"
                         style="width:350px; max-width:90vw;">

                        <div class="dropdown-header d-flex justify-content-between">

                            <strong>Notifications</strong>

                            <span class="badge bg-primary">
                                {{ $unreadCount }} Unread
                            </span>

                        </div>

                        <div style="max-height:350px; overflow-y:auto;">

                            @forelse($recentNotifications as $notification)

                                <div class="dropdown-item-text border-top py-3">

                                    <strong>
                                        {{ $notification->data['title'] ?? 'Stock Alert' }}
                                    </strong>

                                    <p class="small text-muted mb-1">
                                        {{ $notification->data['message'] ?? '' }}
                                    </p>

                                    <small class="text-muted">
                                        {{ $notification->created_at->diffForHumans() }}
                                    </small>

                                    @if(!$notification->read_at)

                                        <form action="{{ route('notifications.read', $notification->id) }}"
                                              method="POST"
                                              class="mt-2">

                                            @csrf

                                            <button class="btn btn-sm btn-outline-primary">
                                                Mark as Read
                                            </button>

                                        </form>

                                    @endif

                                </div>

                            @empty

                                <div class="text-center py-3">
                                    No notifications available.
                                </div>

                            @endforelse

                        </div>

                        <div class="dropdown-divider"></div>

                        <a href="{{ route('notifications.index') }}"
                           class="dropdown-item text-center text-primary">

                            View All Notifications

                        </a>

                    </div>

                </li>
-->

                                {{-- DESKTOP PUSH NOTIFICATIONS --}}
                <li class="nav-item d-flex align-items-center me-2">
                    <button type="button"
        id="enablePushNotifications"
        class="desktop-notification-btn">
    <i class="bi bi-bell-fill me-1"></i>
    Enable Desktop Notifications
</button>
                </li>

                {{-- ADMIN PROFILE --}}

                <li class="nav-item dropdown">

                    <a class="nav-link"
                       href="#"
                       data-bs-toggle="dropdown">

                        <i class="bi bi-person-circle fs-5"></i>

                        {{ Auth::user()->name }}

                    </a>

                    <div class="dropdown-menu dropdown-menu-end">

                        <span class="dropdown-item-text">
                            Administrator
                        </span>

                        <div class="dropdown-divider"></div>

                        <a href="{{ route('logout') }}"
                           class="dropdown-item"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">

                            <i class="bi bi-box-arrow-right me-2"></i>
                            Logout

                        </a>

                    </div>

                </li>

            </ul>

        </div>

    </nav>


    {{-- SIDEBAR --}}

    <aside class="app-sidebar bg-body-secondary shadow"
           data-bs-theme="dark">

        <div class="sidebar-brand">

           <a href="{{ route('dashboard') }}" class="brand-link text-center">
    <span class="cafe-leen-brand">Cafe Leen</span>
</a>

        </div>


        <div class="sidebar-wrapper">

            <nav class="mt-2">

                <ul class="nav sidebar-menu flex-column"
                    data-lte-toggle="treeview"
                    role="menu"
                    data-accordion="false">


                    {{-- DASHBOARD --}}

                    <li class="nav-item">

                        <a href="{{ route('dashboard') }}"
                           class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-speedometer"></i>

                            <p>Dashboard</p>

                        </a>

                    </li>


                    {{-- STOCK MANAGEMENT --}}

                   @php
    $stockManagementActive = request()->routeIs(
        'stock-in.*',
        'stock-out.*',
        'stock-opening.*',
        'stock-report.*'
    );
@endphp

<li class="nav-item {{ $stockManagementActive ? 'menu-open' : '' }}">

    <a href="#"
       class="nav-link {{ $stockManagementActive ? 'active' : '' }}">

        <i class="nav-icon bi bi-box-seam"></i>

        <p>
            Stock Management
            <i class="nav-arrow bi bi-chevron-right"></i>
        </p>
    </a>

    <ul class="nav nav-treeview">

      <li class="nav-item">
    <a href="{{ route('stock-opening.index') }}"
       class="nav-link {{ request()->routeIs('stock-opening.*') ? 'active' : '' }}">

        <i class="nav-icon bi bi-box-seam"></i>
        <p>Stock Opening</p>
    </a>
</li>

        <li class="nav-item">
            <a href="{{ route('stock-in.index') }}"
               class="nav-link {{ request()->routeIs('stock-in.*') ? 'active' : '' }}">

                <i class="nav-icon bi bi-box-arrow-in-down"></i>
                <p>Stock In</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('stock-out.index') }}"
               class="nav-link {{ request()->routeIs('stock-out.*') ? 'active' : '' }}">

                <i class="nav-icon bi bi-box-arrow-up"></i>
                <p>Stock Out</p>
            </a>
        </li>

     {{-- Stock Adjustment --}}
<li class="nav-item">
    <a href="{{ route('stock-adjustment.index') }}"
       class="nav-link {{ request()->routeIs('stock-adjustment.*') ? 'active' : '' }}">
        <i class="nav-icon bi bi-sliders"></i>
        <p>Stock Adjustment</p>
    </a>
</li>

        

    </ul>

</li>




{{-- REPORT --}}

@php
    $reportActive = request()->routeIs(
    'stock-opening-report.*',
    'stock-in-report.*',
    'stock-out-report.*',
    'stock-adjustment-report.*',
    'item-report.*'
);
@endphp

<li class="nav-item {{ $reportActive ? 'menu-open' : '' }}">

    <a href="#"
       class="nav-link {{ $reportActive ? 'active' : '' }}">

        <i class="nav-icon bi bi-file-earmark-bar-graph"></i>

        <p>
            Report
            <i class="nav-arrow bi bi-chevron-right"></i>
        </p>

    </a>

    <ul class="nav nav-treeview">

        <li class="nav-item">
            <a href="{{ route('stock-opening-report.index') }}"
               class="nav-link {{ request()->routeIs('stock-opening-report.*') ? 'active' : '' }}">
                <i class="nav-icon bi bi-file-earmark-text"></i>
                <p>Stock Opening Report</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('stock-in-report.index') }}"
               class="nav-link {{ request()->routeIs('stock-in-report.*') ? 'active' : '' }}">
                <i class="nav-icon bi bi-file-earmark-text"></i>
                <p>Stock In Report</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('stock-out-report.index') }}"
               class="nav-link {{ request()->routeIs('stock-out-report.*') ? 'active' : '' }}">
                <i class="nav-icon bi bi-file-earmark-text"></i>
                <p>Stock Out Report</p>
            </a>
        </li>


        <li class="nav-item">
    <a href="{{ route('stock-adjustment-report.index') }}"
       class="nav-link {{ request()->routeIs('stock-adjustment-report.*') ? 'active' : '' }}">
        <i class="nav-icon bi bi-file-earmark-text"></i>
        <p>Stock Adjustment Report</p>
    </a>
</li>

           <li class="nav-item">
    <a href="{{ route('item-report.index') }}"
       class="nav-link {{ request()->routeIs('item-report.*') ? 'active' : '' }}">
        <i class="nav-icon bi bi-file-earmark-spreadsheet"></i>
        <p>Item Report</p>
    </a>
</li>

    </ul>

</li>

                    {{-- MASTER DATA --}}

                    <li class="nav-header">
                        MASTER DATA
                    </li>


                    {{-- ITEMS --}}

                    <li class="nav-item {{ request()->routeIs('items.*', 'categories.*', 'units.*') ? 'menu-open' : '' }}">

                        <a href="#"
                           class="nav-link {{ request()->routeIs('items.*', 'categories.*', 'units.*') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-box-seam"></i>

                            <p>
                                Items
                                <i class="nav-arrow bi bi-chevron-right"></i>
                            </p>

                        </a>


                        <ul class="nav nav-treeview">

                            <li class="nav-item">

                                <a href="{{ route('items.index') }}"
                                   class="nav-link {{ request()->routeIs('items.*') ? 'active' : '' }}">

                                    <i class="nav-icon bi bi-list-ul"></i>

                                    <p>All Items</p>

                                </a>

                            </li>


                            <li class="nav-item">

                                <a href="{{ route('categories.index') }}"
                                   class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">

                                    <i class="nav-icon bi bi-tags"></i>

                                    <p>Categories</p>

                                </a>

                            </li>


                            <li class="nav-item">

                                <a href="{{ route('units.index') }}"
                                   class="nav-link {{ request()->routeIs('units.*') ? 'active' : '' }}">

                                    <i class="nav-icon bi bi-rulers"></i>

                                    <p>Units</p>

                                </a>

                            </li>


                            <li class="nav-item">
    <a href="{{ route('items.deleted') }}"
       class="nav-link {{ request()->routeIs('items.deleted') ? 'active' : '' }}">

        <i class="nav-icon bi bi-trash"></i>
        <p>Deleted Products</p>

    </a>
</li>

                        </ul>

                    </li>


                    {{-- SUPPLIERS --}}

                    <li class="nav-item">

                        <a href="{{ route('suppliers.index') }}"
                           class="nav-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-truck"></i>

                            <p>Suppliers</p>

                        </a>

                    </li>


                    {{-- AUDIT LOGS --}}

<li class="nav-item">

    <a href="{{ route('audit-logs.index') }}"
       class="nav-link {{ request()->routeIs('audit-logs.*') ? 'active' : '' }}">

        <i class="nav-icon bi bi-clock-history"></i>

        <p>Audit Logs</p>

    </a>

</li>


{{-- ACCOUNT --}}

<li class="nav-header">
    ACCOUNT
</li>


                    <li class="nav-item">

                        <a href="{{ route('logout') }}"
                           class="nav-link"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">

                            <i class="nav-icon bi bi-box-arrow-right"></i>

                            <p>Logout</p>

                        </a>

                    </li>

                </ul>

            </nav>

        </div>

    </aside>


    {{-- MAIN CONTENT --}}

    <main class="app-main">

        <div class="app-content-header">

            <div class="container-fluid">

                <h3 class="mb-0">
                    @yield('page-title')
                </h3>

            </div>

        </div>


        <div class="app-content">

            <div class="container-fluid">

                @if(session('success'))

                    <div class="alert alert-success alert-dismissible fade show">

                        {{ session('success') }}

                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="alert">
                        </button>

                    </div>

                @endif

<!--
               <div class="container-fluid mb-3 text-end">
    <button type="button" class="btn btn-outline-secondary"
            onclick="history.back()">
        <i class="bi bi-arrow-left"></i> Back
    </button>
</div>
-->

@yield('content')

            </div>

        </div>

    </main>


    {{-- FOOTER --}}

    <footer class="app-footer">

        <strong>CAFE LEEN</strong> Warehouse Management System

    </footer>


    {{-- LOGOUT FORM --}}

    <form id="logout-form"
          action="{{ route('logout') }}"
          method="POST"
          class="d-none">

        @csrf

    </form>

</div>



<script>
document.addEventListener('DOMContentLoaded', async function () {

    const button = document.getElementById('enablePushNotifications');

    if (!button) return;

    const publicKey = @json(config('services.webpush.vapid.public_key'));

    function urlBase64ToUint8Array(base64String) {
        const padding = '='.repeat((4 - base64String.length % 4) % 4);
        const base64 = (base64String + padding)
            .replace(/-/g, '+')
            .replace(/_/g, '/');

        const rawData = window.atob(base64);
        return Uint8Array.from([...rawData].map(char => char.charCodeAt(0)));
    }

    if (!('serviceWorker' in navigator) || !('PushManager' in window)) {
        button.textContent = 'Notifications Not Supported';
        button.disabled = true;
        return;
    }

    try {
        const registration = await navigator.serviceWorker.register('/sw.js');
        const existingSubscription = await registration.pushManager.getSubscription();

        if (existingSubscription) {
            button.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i> Notifications Enabled';
            button.disabled = true;
        }
    } catch (error) {
        console.error('Service worker error:', error);
    }

    button.addEventListener('click', async function () {

        try {
            if (!publicKey) {
                throw new Error('VAPID public key is missing.');
            }

            button.disabled = true;
            button.textContent = 'Activating...';

            const permission = await Notification.requestPermission();

            if (permission !== 'granted') {
                button.textContent = 'Permission Not Granted';
                button.disabled = false;
                return;
            }

            const registration = await navigator.serviceWorker.ready;

            let subscription = await registration.pushManager.getSubscription();

            if (!subscription) {
                subscription = await registration.pushManager.subscribe({
                    userVisibleOnly: true,
                    applicationServerKey: urlBase64ToUint8Array(publicKey)
                });
            }

            const response = await fetch('{{ route("push-subscriptions.store") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(subscription.toJSON())
            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message || 'Unable to save subscription.');
            }

            button.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i> Notifications Enabled';

            alert('Desktop notifications enabled successfully!');

        } catch (error) {
            console.error('Push subscription error:', error);
            alert('Unable to enable notifications: ' + error.message);

            button.textContent = 'Enable Desktop Notifications';
            button.disabled = false;
        }

    });

});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


@if(session('success'))
<script>
    window.__draftSubmissionSucceeded = true;
</script>
@endif

@yield('scripts')
</body>

</html>