@extends('layouts.app')
@section('title','All Coupons')
@section('heading','All Coupons')
@section('content')
@php
  $sortLink = fn($col) => route('coupons.index', array_merge(request()->query(), ['sort'=>$col,'dir'=>($sort==$col && $dir=='asc') ? 'desc':'asc']));
  $arrow = fn($col) => $sort==$col ? ($dir=='asc' ? '↑' : '↓') : '';
@endphp
<div class="panel">
    <div class="panel-head">
        <form method="GET" class="d-flex gap-2 flex-wrap flex-grow-1">
            <div class="input-icon" style="min-width:240px;flex:1"><i class="bi bi-search"></i><input name="code" value="{{ request('code') }}" class="form-control" placeholder="Search by coupon code"></div>
            <select name="status" class="form-select" style="max-width:160px" onchange="this.form.submit()">
                <option value="">All Status</option>
                @foreach(['Active','Inactive','Expired'] as $s)<option @selected(request('status')==$s)>{{ $s }}</option>@endforeach
            </select>
            <button class="btn-soft"><i class="bi bi-funnel"></i> Filter</button>
            <a href="{{ route('coupons.index') }}" class="btn-soft">Reset</a>
        </form>
        <div class="d-flex gap-2">
            <a href="{{ route('coupons.export', request()->only('code','status')) }}" class="btn-soft"><i class="bi bi-download"></i> CSV</a>
            <a href="{{ route('coupons.create') }}" class="btn btn-grad"><i class="bi bi-plus-lg"></i> Add</a>
        </div>
    </div>

    <div class="table-responsive">
    <table class="table table-modern">
        <thead><tr>
            <th>#</th>
            <th><a href="{{ $sortLink('couponCode') }}">Code {{ $arrow('couponCode') }}</a></th>
            <th>Type</th>
            <th><a href="{{ $sortLink('discountValue') }}">Value {{ $arrow('discountValue') }}</a></th>
            <th>Valid From</th>
            <th><a href="{{ $sortLink('validUntil') }}">Valid Until {{ $arrow('validUntil') }}</a></th>
            <th>Life</th>
            <th><a href="{{ $sortLink('status') }}">Status {{ $arrow('status') }}</a></th>
            <th class="text-end">Actions</th>
        </tr></thead>
        <tbody>
        @forelse($coupons as $c)
            <tr style="--i:{{ $loop->index }}">
                <td class="text-secondary">{{ $loop->iteration + ($coupons->currentPage()-1)*$coupons->perPage() }}</td>
                <td><span class="code-chip">{{ $c->couponCode }}</span></td>
                <td>{{ $c->discountType }}</td>
                <td class="fw-bold">{{ $c->displayValue() }}</td>
                <td>{{ $c->validFrom->format('d M Y') }}</td>
                <td>{{ $c->validUntil->format('d M Y') }}</td>
                <td><div class="mini-bar {{ $c->lifePercent() < 25 ? 'low':'' }}" style="--w:{{ $c->lifePercent() }}%"><span></span></div></td>
                <td><span class="pill pill-{{ $c->state() }}">{{ $c->stateLabel() }}</span></td>
                <td class="text-end text-nowrap">
                    <a href="{{ route('coupons.edit',$c) }}" class="act act-edit" title="Edit"><i class="bi bi-pencil-square"></i></a>
                    <form method="POST" action="{{ route('coupons.status',$c) }}" class="d-inline">@csrf @method('PATCH')
                        <button class="act act-toggle" title="{{ $c->status=='Active' ? 'Deactivate':'Activate' }}"><i class="bi bi-toggle-{{ $c->status=='Active' ? 'on':'off' }}"></i></button></form>
                    <button type="button" class="act act-del" title="Delete" data-delete="{{ route('coupons.destroy',$c) }}" data-code="{{ $c->couponCode }}"><i class="bi bi-trash3"></i></button>
                </td>
            </tr>
        @empty
            <tr><td colspan="9" class="text-center text-secondary py-5"><i class="bi bi-inbox fs-1 d-block"></i>No coupons found.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
    <div class="mt-2">{{ $coupons->links('pagination::bootstrap-5') }}</div>
</div>

<div class="modal fade" id="deleteModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered modal-sm"><div class="modal-content text-center p-4">
    <div class="del-icon"><i class="bi bi-trash3-fill"></i></div>
    <h5 class="fw-bold">Delete coupon?</h5>
    <p class="text-secondary">Coupon <b id="deleteCode"></b> will be removed permanently.</p>
    <form method="POST" id="deleteForm" class="d-flex gap-2 justify-content-center">@csrf @method('DELETE')
        <button type="button" class="btn-soft" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-danger" style="border-radius:10px">Yes, Delete</button>
    </form>
</div></div></div>
@endsection
