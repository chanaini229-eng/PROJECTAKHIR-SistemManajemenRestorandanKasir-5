<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class AdminReportController extends Controller
{
    public function index(Request $request)
    {
        $customers = User::where('role', 'pelanggan')->orderBy('name')->get();
        $query = Order::with(['items', 'user'])
            ->where('payment_status', 'paid')
            ->latest();

        if ($request->filled('user_id') && $request->user_id !== 'semua') {
            $query->where('user_id', $request->user_id);
        }

        $orders = $query->paginate(12)->withQueryString();

        $statsQuery = Order::where('payment_status', 'paid');
        if ($request->filled('user_id') && $request->user_id !== 'semua') {
            $statsQuery->where('user_id', $request->user_id);
        }

        $totalRevenue = (clone $statsQuery)->sum('total_price');
        $totalOrders = (clone $statsQuery)->count();

        return view('admin.reports.index', compact(
            'orders',
            'customers',
            'totalRevenue',
            'totalOrders'
        ));
    }
}