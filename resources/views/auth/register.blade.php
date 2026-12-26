@extends('layouts.app')

@section('content')
    <h2>Register</h2>
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <input type="text" name="name" value="{{ old('name') }}" class="form-control mb-2" placeholder="Name" required>
        <input type="email" name="email" value="{{ old('email') }}" class="form-control mb-2" placeholder="Email" required>
        <input type="password" name="password" class="form-control mb-2" placeholder="Password (8+ characters)" required>
        <input type="password" name="password_confirmation" class="form-control mb-2" placeholder="Confirm password" required>
        <button class="btn btn-primary">Create account</button>
    </form>
@endsection
