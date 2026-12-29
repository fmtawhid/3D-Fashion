<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveCouponRequest;
use App\Models\Coupon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CouponController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();

        $coupons = Coupon::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where('code', 'like', '%'.$search.'%');
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.coupons.index', compact('coupons', 'search'));
    }

    public function create(): View
    {
        return view('admin.coupons.create', ['coupon' => new Coupon]);
    }

    public function store(SaveCouponRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['expires_at'] = $data['expires_at'] ?? null;
        $data['is_active'] = $request->boolean('is_active', true);
        Coupon::query()->create($data);

        return to_route('admin.coupons.index')->with('success', 'Coupon created successfully.');
    }

    public function edit(Coupon $coupon): View
    {
        return view('admin.coupons.edit', compact('coupon'));
    }

    public function update(SaveCouponRequest $request, Coupon $coupon): RedirectResponse
    {
        $data = $request->validated();
        $data['expires_at'] = $data['expires_at'] ?? null;
        $data['is_active'] = $request->boolean('is_active');
        $coupon->update($data);

        return to_route('admin.coupons.index')->with('success', 'Coupon updated successfully.');
    }

    public function destroy(Coupon $coupon): RedirectResponse
    {
        $coupon->delete();

        return to_route('admin.coupons.index')->with('success', 'Coupon deleted successfully.');
    }
}
