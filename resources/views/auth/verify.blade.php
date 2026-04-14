@extends('layouts.auth')

@section('content')
<div class="card shadow border-0" style="width: 400px;">
    <div class="card-body text-center p-4">

        <h5 class="mb-3">Verify Email</h5>

        <p class="text-muted">
            Please check your email for verification link.
        </p>

        <form method="POST" action="{{ route('verification.resend') }}">
            @csrf
            <button class="btn btn-primary">
                Resend Email
            </button>
        </form>

    </div>
</div>
@endsection