@extends('layouts.app')
@section('title','Edit Coupon')
@section('heading','Edit Coupon')
@section('content')
<div class="panel">
    <form method="POST" action="{{ route('coupons.update', $coupon) }}" data-coupon-form>@csrf @method('PUT')
        @include('admin.coupons._form')
        <div class="mt-4 d-flex gap-2"><button class="btn btn-grad"><i class="bi bi-check2-circle"></i> Update Coupon</button><a href="{{ route('coupons.index') }}" class="btn-soft">Cancel</a></div>
    </form>
</div>
@endsection
