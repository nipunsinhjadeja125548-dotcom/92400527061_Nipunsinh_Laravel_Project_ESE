@extends('layouts.app')
@section('title','Coupons')
@section('heading', ['available'=>'Available Coupons','active'=>'Active Coupons','inactive'=>'Inactive / Expired Coupons'][$filter] ?? 'Coupons')
@section('content')
<div class="panel-head">
    <div class="chips">
        @foreach(['available'=>'Available','active'=>'Active','inactive'=>'Inactive / Expired'] as $k=>$l)
            <a href="{{ route('user.coupons.index',['filter'=>$k]) }}" class="chip {{ $filter==$k ? 'active':'' }}">{{ $l }}</a>
        @endforeach
    </div>
    <form method="GET" class="d-flex gap-2">
        <input type="hidden" name="filter" value="{{ $filter }}">
        <div class="input-icon"><i class="bi bi-search"></i><input name="code" value="{{ request('code') }}" class="form-control" placeholder="Search by code"></div>
        <button class="btn btn-grad">Search</button>
    </form>
</div>
@if($coupons->count())
<div class="ticket-grid">@foreach($coupons as $c)@include('partials.ticket',['coupon'=>$c,'i'=>$loop->index])@endforeach</div>
@else
<div class="panel text-center text-secondary py-5"><i class="bi bi-inbox fs-1 d-block"></i>No coupons found.</div>
@endif
<div class="mt-4">{{ $coupons->links('pagination::bootstrap-5') }}</div>
@endsection
