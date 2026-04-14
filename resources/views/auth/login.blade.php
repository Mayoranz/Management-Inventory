@extends('layouts.auth')

@section('content')
<div class="card shadow border-0" style="width: 400px;">
    <div class="card-body p-4">

        <h4 class="text-center mb-4">Login</h4>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <input type="email" name="email"
                    class="form-control @error('email') is-invalid @enderror"
                    placeholder="Email" required>

                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <input type="password" name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="Password" required>

                @error('password')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-check mb-3">
                <input type="checkbox" name="remember" class="form-check-input">
                <label class="form-check-label">Remember Me</label>
            </div>

            <button class="btn btn-primary w-100">Login</button>

            <div class="text-center mt-2">
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}">
                     Forgot Password?
                    </a>
                @endif
            </div>
            
            <div class="text-center mt-3">
                <a href="{{ route('register') }}">Create account</a>
            </div>

        </form>

    </div>
</div>
@endsection