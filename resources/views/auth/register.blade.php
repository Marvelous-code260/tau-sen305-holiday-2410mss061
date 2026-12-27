@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <div class="card mx-auto mt-4" style="max-width: 420px">
        <div class="card-body p-4">
            <h1 class="h3 text-center">Join TAU Blog</h1>
            <p class="text-secondary text-center mb-4">Create your account.</p>
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <input type="text" name="name" value="{{ old('name') }}" class="form-control form-control-lg mb-3" placeholder="Name" required>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control form-control-lg mb-3" placeholder="Email" required>
                <input type="password" name="password" class="form-control form-control-lg mb-3" placeholder="Password (8+ characters)" required>
                <input type="password" name="password_confirmation" class="form-control form-control-lg mb-4" placeholder="Confirm password" required>
                <button class="btn btn-primary btn-lg w-100">Create account</button>
            </form>
            <p class="text-center text-secondary mt-3 mb-0">Already registered? <a href="{{ route('login') }}">Log in</a></p>
        </div>
    </div>
@endsection
