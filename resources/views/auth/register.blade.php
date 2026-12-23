@extends('layouts.app')

@section('title', 'Register — SPH')

@section('content')
<div class="d-flex align-items-center justify-content-center" style="min-height: 100vh;">
    <div class="card p-4" style="width: 480px;">
        <h3 class="mb-3"><i class="bi bi-person-plus"></i> Create Account</h3>
        <form method="POST" action="{{ route('register.post') }}">
            @csrf
            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach
                </div>
            @endif
            <div class="mb-3"><label class="form-label">Full Name</label><input type="text" name="name" class="form-control" value="{{ old('name') }}" required></div>
            <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email') }}" required></div>
            <div class="row">
                <div class="col-md-6 mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required minlength="8"></div>
                <div class="col-md-6 mb-3"><label class="form-label">Confirm Password</label><input type="password" name="password_confirmation" class="form-control" required minlength="8"></div>
            </div>
            <div class="mb-3"><label class="form-label">Organization Name</label><input type="text" name="tenant_name" class="form-control" value="{{ old('tenant_name') }}" required></div>
            <button class="btn btn-primary w-100">Create Account</button>
            <p class="text-center mt-3 small">Already have an account? <a href="{{ route('login') }}">Sign In</a></p>
        </form>
    </div>
</div>
@endsection