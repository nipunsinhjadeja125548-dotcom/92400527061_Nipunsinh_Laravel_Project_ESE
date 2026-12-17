<?php

namespace App\Http\Controllers;

use App\Models\Coupon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();
        $stats = [
            'total' => Coupon::count(),
            'active' => Coupon::where('status', 'Active')->count(),
            'inactive' => Coupon::where('status', 'Inactive')->count(),
            'expiring' => Coupon::where('status', 'Active')->whereBetween('validUntil', [$today, now()->addDays(7)->toDateString()])->count(),
        ];
        $recent = Coupon::latest()->take(5)->get();
        $expiringSoon = Coupon::where('status', 'Active')->whereBetween('validUntil', [$today, now()->addDays(7)->toDateString()])
            ->orderBy('validUntil')->take(4)->get();
        $activePercent = $stats['total'] ? round($stats['active'] / $stats['total'] * 100) : 0;

        return auth()->user()->isAdmin()
            ? view('admin.dashboard', compact('stats', 'recent', 'expiringSoon', 'activePercent'))
            : view('user.dashboard', compact('stats', 'expiringSoon', 'activePercent'));
    }
}
