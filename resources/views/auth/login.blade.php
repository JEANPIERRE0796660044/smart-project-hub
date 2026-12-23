@extends('layouts.app')

@section('title', 'Login — SPH')

@section('content')
<div class="d-flex align-items-center justify-content-center" style="min-height: 100vh;">
    <div class="card p-4" style="width: 420px;">
        <h3 class="mb-3"><i class="bi bi-box-arrow-in-right"></i> Sign In</h3>
        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach
                </div>
            @endif
            <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email') }}" required></div>
            <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
            <button class="btn btn-primary w-100">Sign In</button>
            <p class="text-center mt-3 small">Don't have an account? <a href="{{ route('register') }}">Register</a></p>
        </form>
    </div>
</div>
@endsection