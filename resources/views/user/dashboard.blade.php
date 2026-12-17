@extends('layouts.app')
@section('title','User Dashboard')
@section('heading','Welcome, '.auth()->user()->name)
@section('content')
@include('partials.stats')
<div class="panel mb-4 d-flex flex-wrap align-items-center gap-4">
    <div class="ring-wrap"><div class="ring ok" style="--p:{{ $activePercent }}"></div><div class="ring-label"><b>{{ $activePercent }}%</b><small>active</small></div></div>
    <div class="flex-1"><h5 class="mb-1">Grab your savings 🎉</h5>
        <p class="text-secondary mb-3">Browse available coupons, copy a code and check its validity in one click.</p>
        <a href="{{ route('user.coupons.index',['filter'=>'available']) }}" class="btn btn-grad">View Available Coupons</a></div>
</div>
@if($expiringSoon->count())
<h5 class="mb-3"><i class="bi bi-alarm text-warning"></i> Hurry up - expiring soon</h5>
<div class="ticket-grid">@foreach($expiringSoon as $c)@include('partials.ticket',['coupon'=>$c,'i'=>$loop->index])@endforeach</div>
@endif
@endsection
