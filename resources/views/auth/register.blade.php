@extends('layouts.auth')

@section('content')
<div class="card shadow border-0" style="width: 420px;">
    <div class="card-body p-4">

        <h4 class="text-center mb-4">Register</h4>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-3">
                <input type="text" name="name"
                    class="form-control"
                    placeholder="Full Name" required>
            </div>

            <div class="mb-3">
                <input type="email" name="email"
                    class="form-control"
                    placeholder="Email" required>
            </div>

            <div class="mb-3">
                <select name="role" class="form-control">
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

            <div class="mb-3">
                <input type="password" name="password"
                    class="form-control"
                    placeholder="Password" required>
            </div>

            <div class="mb-3">
                <input type="password" name="password_confirmation"
                    class="form-control"
                    placeholder="Confirm Password" required>
            </div>

            <button class="btn btn-success w-100">Register</button>

            <div class="text-center mt-3">
                <a href="{{ route('login') }}">Already have account?</a>
            </div>

        </form>

    </div>
</div>
@endsection