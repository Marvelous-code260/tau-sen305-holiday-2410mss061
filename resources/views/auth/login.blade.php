@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <div class="card mx-auto mt-4" style="max-width: 420px">
        <div class="card-body p-4">
            <h1 class="h3 text-center">Welcome back</h1>
            <p class="text-secondary text-center mb-4">Log in to write and comment.</p>
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <label class="form-label" for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control form-control-lg mb-3" required>
                <label class="form-label" for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control form-control-lg mb-4" required>
                <button class="btn btn-primary btn-lg w-100">Log in</button>
            </form>
            <p class="text-center text-secondary mt-3 mb-0">New here? <a href="{{ route('register') }}">Create an account</a></p>
        </div>
    </div>
@endsection
