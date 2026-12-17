@extends('layouts.guest')
@section('title','Login')
@section('content')
<h3 class="fw-bold mb-1">Welcome back 👋</h3>
<p class="text-secondary mb-4">Login to continue to your dashboard.</p>
<form method="POST" action="{{ route('login') }}">@csrf
    <div class="mb-3"><label class="form-label">Email</label>
        <div class="input-icon"><i class="bi bi-envelope"></i><input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="you@example.com"></div>
        @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror</div>
    <div class="mb-3"><label class="form-label">Password</label>
        <div class="input-icon"><i class="bi bi-lock"></i><input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="••••••••"></div>
        @error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror</div>
    <div class="form-check mb-4"><input class="form-check-input" type="checkbox" name="remember" id="r"><label class="form-check-label" for="r">Remember me</label></div>
    <button class="btn btn-grad w-100 py-2">Login <i class="bi bi-arrow-right"></i></button>
</form>
<p class="mt-4 mb-0 text-center text-secondary">New user? <a href="{{ route('register') }}" class="fw-semibold">Create account</a></p>
@endsection
