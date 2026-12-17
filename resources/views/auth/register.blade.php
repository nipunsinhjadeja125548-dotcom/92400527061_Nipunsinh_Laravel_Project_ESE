@extends('layouts.guest')
@section('title','Register')
@section('content')
<h3 class="fw-bold mb-1">Create account ✨</h3>
<p class="text-secondary mb-4">Register to view available coupons.</p>
<form method="POST" action="{{ route('register') }}">@csrf
    @foreach([['name','Name','text','bi-person'],['email','Email','email','bi-envelope'],['password','Password','password','bi-lock'],['password_confirmation','Confirm Password','password','bi-lock-fill']] as [$f,$l,$t,$ic])
    <div class="mb-3"><label class="form-label">{{ $l }}</label>
        <div class="input-icon"><i class="bi {{ $ic }}"></i><input type="{{ $t }}" name="{{ $f }}" value="{{ $t=='password' ? '' : old($f) }}" class="form-control @error($f) is-invalid @enderror"></div>
        @error($f)<div class="text-danger small mt-1">{{ $message }}</div>@enderror</div>
    @endforeach
    <button class="btn btn-grad w-100 py-2 mt-2">Register <i class="bi bi-arrow-right"></i></button>
</form>
<p class="mt-4 mb-0 text-center text-secondary">Already registered? <a href="{{ route('login') }}" class="fw-semibold">Login</a></p>
@endsection
