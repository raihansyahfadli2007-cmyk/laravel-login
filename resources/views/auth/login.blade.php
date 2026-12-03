@extends('layouts.app')

@section('title', 'Login')

@section('content')

<div class="login-page">

    <div class="login-card">

        {{-- Logo --}}
        <div class="logo-area">
            <div class="logo-icon">
                <span>✧</span>
            </div>

            <h2>LoginRegister.com</h2>

            <p class="logo-caption">
                We try to provide best solution for you
            </p>
        </div>

        <h6 class="form-heading">
            Sign in to your account
        </h6>

        {{-- Pesan berhasil --}}
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Pesan error --}}
        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Form Login --}}
        <form action="{{ route('login.post') }}" method="POST">

            @csrf

            <div class="mb-4">
                <input
                    type="email"
                    name="email"
                    class="form-control custom-input"
                    placeholder="Email Address"
                    value="{{ old('email') }}"
                    required
                    autofocus
                >
            </div>

            <div class="mb-4">
                <input
                    type="password"
                    name="password"
                    class="form-control custom-input"
                    placeholder="Password"
                    required
                >
            </div>

            <div class="login-options">

                <div class="form-check">
                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                        class="form-check-input"
                        id="remember"
                    >

                    <label for="remember" class="form-check-label">
                        Keep me logged in
                    </label>
                </div>

            </div>

            <button type="submit" class="btn btn-primary custom-button">
                Login
            </button>

        </form>

        <div class="bottom-text">
            Don't have an account?
            <a href="{{ route('register') }}">Sign up</a>
        </div>

    </div>

</div>

@endsection