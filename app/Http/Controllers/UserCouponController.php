<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use Illuminate\Http\Request;

class UserCouponController extends Controller
{
    // filter: available | active | inactive
    public function index(Request $request)
    {
        $filter = $request->get('filter', 'available');
        $today = now()->toDateString();
        $q = Coupon::query()->when($request->code, fn ($x) => $x->where('couponCode', 'like', "%{$request->code}%"));

        match ($filter) {
            'active' => $q->where('status', 'Active'),
            'inactive' => $q->where(fn ($x) => $x->where('status', 'Inactive')->orWhere('validUntil', '<', $today)),
            default => $q->where('status', 'Active')->where('validFrom', '<=', $today)->where('validUntil', '>=', $today),
        };

        $coupons = $q->latest()->paginate(10)->withQueryString();
        return view('user.coupons.index', compact('coupons', 'filter'));
    }

    public function show(Coupon $coupon) { return view('user.coupons.show', compact('coupon')); }
}
