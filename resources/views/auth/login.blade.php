@extends('layouts.app')
@section('title', 'Login â€” SPH')
@section('content')
<div class="d-flex align-items-center justify-content-center p-3" style="min-height: 100vh;">
    <div class="card p-4 w-100" style="max-width: 420px;">
        <h3 class="mb-3"><i class="bi bi-box-arrow-in-right"></i> Sign In</h3>
        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email') }}" required></div>
            <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
            <button class="btn btn-primary w-100">Sign In</button>
            <p class="text-center mt-3 small">Don't have an account? <a href="{{ route('register') }}">Register</a></p>
        </form>
    </div>
</div>
@endsection