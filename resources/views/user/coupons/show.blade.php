@extends('layouts.app')
@section('title','Coupon Details')
@section('heading','Coupon Details')
@section('content')
@php $st=$coupon->state(); $tone = $st=='valid' ? 'ok' : ($st=='upcoming' ? 'warn' : 'bad'); @endphp
<div class="panel">
    <div class="d-flex flex-wrap gap-4 align-items-center mb-4">
        <div class="ring-wrap"><div class="ring {{ $tone }}" style="--p:{{ $coupon->lifePercent() }}"></div>
            <div class="ring-label"><b>{{ $coupon->daysLeft() }}</b><small>days left</small></div></div>
        <div>
            <span class="code-chip fs-4">{{ $coupon->couponCode }}
                <button class="copy-btn" data-copy="{{ $coupon->couponCode }}" title="Copy"><i class="bi bi-clipboard"></i></button></span>
            <div class="display-6 fw-bold mt-2">{{ $coupon->displayValue() }} <small class="fs-6 text-secondary">OFF</small></div>
            <span class="pill pill-{{ $st }} mt-1">{{ $coupon->stateLabel() }}</span>
        </div>
    </div>
    <div class="detail-grid mb-4">
        <div class="detail-item"><span>Discount Type</span><b>{{ $coupon->discountType }}</b></div>
        <div class="detail-item"><span>Discount Value</span><b>{{ $coupon->displayValue() }}</b></div>
        <div class="detail-item"><span>Valid From</span><b>{{ $coupon->validFrom->format('d M Y') }}</b></div>
        <div class="detail-item"><span>Valid Until</span><b>{{ $coupon->validUntil->format('d M Y') }}</b></div>
        <div class="detail-item"><span>Status</span><b>{{ $coupon->status }}</b></div>
    </div>
    <div class="verdict {{ $tone }}"><i class="bi bi-{{ $tone=='ok' ? 'patch-check-fill' : ($tone=='warn' ? 'exclamation-triangle-fill' : 'x-octagon-fill') }} fs-4"></i>{{ $coupon->validityMessage() }}</div>
    <a href="{{ route('user.coupons.index') }}" class="btn-soft d-inline-block mt-4"><i class="bi bi-arrow-left"></i> Back to coupons</a>
</div>
@endsection
