@extends('auth-layout')

@section('content')
<section class="login-section">
    <div class="login-image">
        <img src="{{ asset('images/login.jpg') }}">
    </div>

    <div class="login-form">
        <h2>Login</h2>
        <p>Your email address will not be published. All fields are required *</p>

        <form method="POST" action="/login">
            @csrf
            <input type="email" name="email" placeholder="Enter email" required>
            <input type="password" name="password" placeholder="Enter password" required>

            <label class="remember">
                <input type="checkbox"> Remember me
            </label>

            <button type="submit">Login</button>
        </form>

        <p>New to Burger Bun? <a href="/register">Register</a></p>
    </div>
</section>
@endsection