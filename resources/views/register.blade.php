@extends('auth-layout')

@section('content')
<section class="login-section">
    <div class="login-image">
        <img src="{{ asset('images/register.jpg') }}">
    </div>

    <div class="login-form">
        <h2>Register</h2>
        <p>Create your Burger Bun account</p>

        <form method="POST" action="/register">
            @csrf
            <input type="text" name="name" placeholder="Enter name" required>
            <input type="email" name="email" placeholder="Enter email" required>
            <input type="password" name="password" placeholder="Enter password" required>

            <button type="submit">Register</button>
        </form>

        <p>Already have account? <a href="/login">Login</a></p>
    </div>
</section>
@endsection