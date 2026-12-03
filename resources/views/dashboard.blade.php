@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="dashboard-page">

    {{-- Navbar --}}
    <nav class="dashboard-navbar">

        <div class="dashboard-nav-content">

            <div class="dashboard-logo">

                <div class="small-logo-icon">
                    ✧
                </div>

                <div>
                    <h4>LoginRegister.com</h4>
                    <small>We try to provide best solution for you</small>
                </div>

            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout-button">
                    Logout
                </button>
            </form>

        </div>

    </nav>

    {{-- Dashboard Content --}}
    <div class="container dashboard-container">

        <div class="dashboard-content">

            {{-- Notifikasi --}}
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @else
                <div class="alert alert-success">
                    You have Successfully logged in
                </div>
            @endif

            <h1>
                Hi, {{ auth()->user()->name }}
            </h1>

            <h4>Welcome to dashboard.</h4>

            <p>
                Using a series of utilities, you can create this
                dashboard, just like the one in previous versions
                of Bootstrap. Check out the examples below for how
                you can remix and restyle it to your liking.
            </p>

            <a href="{{ route('dashboard') }}"
               class="btn btn-primary dashboard-button">
                Dashboard
            </a>

        </div>

    </div>

</div>

@endsection