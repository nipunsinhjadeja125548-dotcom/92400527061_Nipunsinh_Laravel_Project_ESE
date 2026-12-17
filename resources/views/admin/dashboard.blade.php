@extends('layouts.app')
@section('title','Admin Dashboard')
@section('heading','Admin Dashboard')
@section('content')
@include('partials.stats')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="panel">
            <div class="panel-head"><h5>Recent Coupons</h5><a href="{{ route('coupons.create') }}" class="btn btn-grad btn-sm"><i class="bi bi-plus-lg"></i> Add Coupon</a></div>
            <div class="table-responsive"><table class="table table-modern">
                <thead><tr><th>Code</th><th>Discount</th><th>Valid Until</th><th>State</th></tr></thead>
                <tbody>
                @forelse($recent as $c)
                    <tr style="--i:{{ $loop->index }}"><td><span class="code-chip">{{ $c->couponCode }}</span></td><td>{{ $c->displayValue() }}</td>
                        <td>{{ $c->validUntil->format('d M Y') }}</td><td><span class="pill pill-{{ $c->state() }}">{{ $c->stateLabel() }}</span></td></tr>
                @empty<tr><td colspan="4" class="text-center text-secondary py-4">No coupons yet.</td></tr>@endforelse
                </tbody></table></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="panel text-center">
            <h5 class="text-start mb-3">Active Ratio</h5>
            <div class="ring-wrap mx-auto"><div class="ring ok" style="--p:{{ $activePercent }}"></div>
                <div class="ring-label"><b>{{ $activePercent }}%</b><small>active</small></div></div>
            <p class="text-secondary small mt-3 mb-0">{{ $stats['active'] }} of {{ $stats['total'] }} coupons are currently active.</p>
        </div>
    </div>
</div>
@if($expiringSoon->count())
<h5 class="mt-4 mb-3"><i class="bi bi-alarm text-warning"></i> Expiring soon</h5>
<div class="ticket-grid">@foreach($expiringSoon as $c)@include('partials.ticket',['coupon'=>$c,'i'=>$loop->index])@endforeach</div>
@endif
@endsection
