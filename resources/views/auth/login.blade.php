@extends('layouts.app')

@section('content')
@include('hader')
<style>
    .fb-wrapper {
        max-width: 380px;
        margin: auto;
        margin-top: 80px;
    }
    .fb-logo {
        font-size: 48px;
        font-weight: 700;
        color: #1877f2;
        text-align: center;
        margin-bottom: 20px;
        font-family: Arial, sans-serif;
    }
    .fb-card {
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        background: #fff;
    }
    .fb-btn {
        background-color: #1877f2;
        border-radius: 6px;
        font-size: 18px;
        padding: 10px;
        width: 100%;
    }
    .fb-create {
        background-color: #42b72a;
        border-radius: 6px;
        font-size: 16px;
        padding: 10px;
        width: 100%;
        margin-top: 10px;
    }
    .fb-link {
        text-align: center;
        margin-top: 15px;
    }
</style>

<div class="fb-wrapper">

    
    <div class="fb-card">
        <div class="fb-logo">Login</div>


        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <input id="email" 
                       type="email" 
                       class="form-control form-control-lg @error('email') is-invalid @enderror" 
                       name="email" 
                       value="{{ old('email') }}" 
                       required 
                       placeholder="Email address or phone number">

                @error('email')
                    <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <div class="mb-3">
                <input id="password" 
                       type="password" 
                       class="form-control form-control-lg @error('password') is-invalid @enderror" 
                       name="password" 
                       required 
                       placeholder="Password">

                @error('password')
                    <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary fb-btn">
                Log In
            </button>

            <div class="fb-link">
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="small text-primary">
                        Forgot Password?
                    </a>
                @endif
            </div>

            <hr>

            <a href="{{ route('register') }}" class="btn fb-create text-white">
                Create New Account
            </a>

        </form>

    </div>
</div>

@endsection
