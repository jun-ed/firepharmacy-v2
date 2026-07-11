<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Prescription;
use App\Models\Product;

class DashboardController extends Controller
{
    /** Admin KPIs and recent activity. */
    public function index()
    {
        return view('admin.dashboard', [
            'kpis' => [
                'orders_total'    => Order::count(),
                'orders_today'    => Order::whereDate('created_at', today())->count(),
                'revenue'         => (float) Order::where('sPaymentStatus', PaymentStatus::Paid->value)->sum('dTotal'),
                'rx_pending'      => Prescription::pending()->count(),
                'products'        => Product::count(),
                'low_stock'       => Product::whereColumn('nStockQuantity', '<=', 'nLowStockThreshold')->count(),
            ],
            'recentOrders'   => Order::with('User')->latest()->take(8)->get(),
            'pendingRx'      => Prescription::pending()->with('User')->latest()->take(8)->get(),
            'awaitingReview' => OrderStatus::RxPending,
        ]);
    }
}
