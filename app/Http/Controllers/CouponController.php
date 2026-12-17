<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CouponController extends Controller
{
    private function rules(?int $id = null): array
    {
        return [
            'couponCode' => ['required', 'string', 'max:50', Rule::unique('coupons', 'couponCode')->ignore($id)],
            'discountType' => ['required', Rule::in(['Percentage', 'Fixed'])],
            'discountValue' => ['required', 'numeric', 'min:0.01', 'max:99999999.99',
                Rule::when(request('discountType') === 'Percentage', ['max:100'])],
            'validFrom' => 'required|date',
            'validUntil' => 'required|date|after_or_equal:validFrom',
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
        ];
    }

    public function index(Request $request)
    {
        $sort = in_array($request->sort, ['couponCode', 'discountValue', 'validUntil', 'status', 'created_at']) ? $request->sort : 'created_at';
        $dir = $request->dir === 'asc' ? 'asc' : 'desc';

        $coupons = Coupon::search($request->code, $request->status)->orderBy($sort, $dir)->paginate(10)->withQueryString();
        return view('admin.coupons.index', compact('coupons', 'sort', 'dir'));
    }

    public function export(Request $request)
    {
        $rows = Coupon::search($request->code, $request->status)->orderBy('id')->get();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Coupon Code', 'Discount Type', 'Discount Value', 'Valid From', 'Valid Until', 'Status', 'State']);
            foreach ($rows as $c) {
                fputcsv($out, [$c->couponCode, $c->discountType, $c->discountValue, $c->validFrom->toDateString(),
                    $c->validUntil->toDateString(), $c->status, $c->stateLabel()]);
            }
            fclose($out);
        }, 'coupons-' . now()->format('Ymd-His') . '.csv', ['Content-Type' => 'text/csv']);
    }

    public function create() { return view('admin.coupons.create'); }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $data['couponCode'] = strtoupper(trim($data['couponCode']));
        if (Coupon::where('couponCode', $data['couponCode'])->exists()) {
            return back()->withErrors(['couponCode' => 'This coupon code already exists.'])->withInput();
        }
        Coupon::create($data);
        return redirect()->route('coupons.index')->with('success', 'Coupon added successfully.');
    }

    public function edit(Coupon $coupon) { return view('admin.coupons.edit', compact('coupon')); }

    public function update(Request $request, Coupon $coupon)
    {
        $data = $request->validate($this->rules($coupon->id));
        $data['couponCode'] = strtoupper(trim($data['couponCode']));
        $coupon->update($data);
        return redirect()->route('coupons.index')->with('success', 'Coupon updated successfully.');
    }

    public function destroy(Coupon $coupon)
    {
        $coupon->delete();
        return redirect()->route('coupons.index')->with('success', 'Coupon deleted successfully.');
    }

    public function toggleStatus(Coupon $coupon)
    {
        $coupon->update(['status' => $coupon->status === 'Active' ? 'Inactive' : 'Active']);
        return back()->with('success', "Status changed to {$coupon->status}.");
    }
}
