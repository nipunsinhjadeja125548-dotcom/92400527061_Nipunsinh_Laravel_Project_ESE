@extends('layouts.app')
@section('title','Add Coupon')
@section('heading','Add New Coupon')
@section('content')
<div class="panel">
    <form method="POST" action="{{ route('coupons.store') }}" data-coupon-form>@csrf
        @include('admin.coupons._form')
        <div class="mt-4 d-flex gap-2"><button class="btn btn-grad"><i class="bi bi-save"></i> Save Coupon</button><a href="{{ route('coupons.index') }}" class="btn-soft">Cancel</a></div>
    </form>
</div>
@endsection
