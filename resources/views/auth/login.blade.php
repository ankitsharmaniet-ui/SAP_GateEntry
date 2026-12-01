@extends('layouts.app')

@section('title', 'Login | SAP Gate Entry')

@section('content')
<div class="container-fluid min-vh-100 d-flex align-items-center
            justify-content-center py-4">

    <div class="card login-card shadow-sm">
        <div class="card-body p-4 p-md-5">

            <div class="text-center mb-4">
                 <div class="mb-3">
        <img src="{{ asset('assets/pnb_logo.JPG') }}"
             alt="PNB Logo"
             style="width: 80px; height: 80px; object-fit: contain;">
    </div>

                <h3 class="fw-bold">Gate Entry</h3>
                <p class="text-secondary">
                    Sign in to your account
                </p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}">
                @csrf

                <div class="mb-3">
                    <label for="login" class="form-label">
                        Email or Employee ID
                    </label>

                    <input
                        type="text"
                        id="login"
                        name="login"
                        value="{{ old('login') }}"
                        class="form-control @error('login') is-invalid @enderror"
                        placeholder="Enter email or employee ID"
                        autocomplete="username"
                        required
                        autofocus
                    >
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="Enter password"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <div class="form-check mb-4">
                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                        class="form-check-input"
                        id="remember"
                    >

                    <label class="form-check-label" for="remember">
                        Remember me
                    </label>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Sign In
                </button>
            </form>

            <p class="text-center text-secondary small mt-4 mb-0">
                Secure Gate Entry Management
            </p>

        </div>
    </div>
</div>
@endsection
