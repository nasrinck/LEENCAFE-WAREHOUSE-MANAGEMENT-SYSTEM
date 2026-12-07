<?php

namespace App\Http\Controllers;

use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        // Total Products
        $totalProducts = Product::count();

        // Latest 10 notifications for the logged-in user
        $notifications = auth()->user()
            ->notifications()
            ->latest()
            ->take(10)
            ->get();

        // Count unread notifications
        $unreadCount = auth()->user()
            ->unreadNotifications()
            ->count();

        return view('dashboard', compact(
            'totalProducts',
            'notifications',
            'unreadCount'
        ));
    }
}