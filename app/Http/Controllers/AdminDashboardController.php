<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\UsageLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalOrders = Order::count();

        $paidOrders = Order::where('payment_status', 'paid')->count();

        $pendingPayments = Order::where('payment_status', 'pending')->count();

        $processingOrders = Order::where('order_status', 'processing')->count();

        $deliveredOrders = Order::where('order_status', 'delivered')->count();

        $totalSales = Order::where('payment_status', 'paid')->sum('amount');

        $totalToolkitsSold = Order::where('payment_status', 'paid')
            ->sum('quantity');

        $pendingSales = Order::where('payment_status', 'pending')
            ->sum('amount');

        $recentOrders = Order::latest()
            ->take(5)
            ->get();

        // Phone registration stats
        $registeredUsers = User::whereNotNull('phone_verified_at')->count();
        $qrRegistrations = User::whereNotNull('phone_verified_at')
            ->where('registration_source', 'qr')
            ->count();
        $aiTutorUsage = UsageLog::where('feature', 'ai_tutor')->count();
        $gameUsage = UsageLog::where('feature', 'games')->count();
        $todayRegistrations = User::whereNotNull('phone_verified_at')
            ->whereDate('created_at', today())
            ->count();
        $todayUsage = UsageLog::whereDate('created_at', today())->count();

        $usersByCountry = User::whereNotNull('phone_verified_at')
            ->select('country_code', DB::raw('count(*) as total'))
            ->groupBy('country_code')
            ->orderBy('total', 'desc')
            ->get();

        $recentUsers = User::whereNotNull('phone_verified_at')
            ->latest()
            ->take(10)
            ->withCount([
                'usageLogs as ai_count' => function ($q) {
                    $q->where('feature', 'ai_tutor');
                },
                'usageLogs as game_count' => function ($q) {
                    $q->where('feature', 'games');
                },
            ])
            ->get();

        return view('admin.dashboard', compact(
            'totalOrders',
            'paidOrders',
            'pendingPayments',
            'processingOrders',
            'deliveredOrders',
            'totalSales',
            'totalToolkitsSold',
            'pendingSales',
            'recentOrders',
            'registeredUsers',
            'qrRegistrations',
            'aiTutorUsage',
            'gameUsage',
            'todayRegistrations',
            'todayUsage',
            'usersByCountry',
            'recentUsers'
        ));
    }
}
