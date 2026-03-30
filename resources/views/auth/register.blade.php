@extends('layouts.app')
@include('hader')
@section('content')
<div class="d-flex justify-content-center align-items-center  bg-light">
    <div class="card shadow-sm p-4" style="width: 400px; border-radius: 10px;">
        <div class="text-center mb-4">
            <h2 class="fw-bold">Sign Up</h2>
            <!-- <p class="text-muted">It's quick and easy.</p> -->
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-3">
                <input id="name" type="text" 
                       class="form-control form-control-lg @error('name') is-invalid @enderror" 
                       name="name" value="{{ old('name') }}" 
                       placeholder="Full Name" required autocomplete="name" autofocus>
                @error('name')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="mb-3">
                <input id="email" type="email" 
                       class="form-control form-control-lg @error('email') is-invalid @enderror" 
                       name="email" value="{{ old('email') }}" 
                       placeholder="Email Address" required autocomplete="email">
                @error('email')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="mb-3">
                <input id="password" type="password" 
                       class="form-control form-control-lg @error('password') is-invalid @enderror" 
                       name="password" placeholder="New Password" required autocomplete="new-password">
                @error('password')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="mb-4">
                <input id="password-confirm" type="password" 
                       class="form-control form-control-lg" 
                       name="password_confirmation" placeholder="Confirm Password" required autocomplete="new-password">
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary btn-lg fw-bold">
                    Sign Up
                </button>
            </div>

            <div class="text-center mt-3">
                <small class="text-muted">Already have an account? <a href="{{ route('login') }}">Log in</a></small>
            </div>
        </form>
    </div>
</div>
@endsection
