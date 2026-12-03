@extends('layouts.app')

@section('title', 'Register')

@section('content')

<div class="login-page">

    <div class="login-card register-card">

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
            Sign up to your account
        </h6>

        {{-- Pesan error --}}
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form Register --}}
        <form action="{{ route('register.post') }}" method="POST">

            @csrf

            <div class="mb-4">
                <input
                    type="text"
                    name="name"
                    class="form-control custom-input"
                    placeholder="Name"
                    value="{{ old('name') }}"
                    required
                >
            </div>

            <div class="mb-4">
                <input
                    type="email"
                    name="email"
                    class="form-control custom-input"
                    placeholder="Email Address"
                    value="{{ old('email') }}"
                    required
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

            <div class="mb-4">
                <input
                    type="password"
                    name="password_confirmation"
                    class="form-control custom-input"
                    placeholder="Confirm Password"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary custom-button">
                Register
            </button>

        </form>

        <div class="bottom-text">
            Have an account?
            <a href="{{ route('login') }}">Sign in</a>
        </div>

    </div>

</div>

@endsection