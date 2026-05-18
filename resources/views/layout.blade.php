<!DOCTYPE html>
<html>
<head>
    <title>Burger Bun</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v=200">

    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
</head>

<body>

@if(!request()->is('admin/*'))

<nav class="navbar">

    <div class="logo">
        🍔 <span>Burger Bun</span>
    </div>

    <ul>
        @if(session('role') == 'admin')
            <li>
                <a href="/admin/dashboard">Dashboard Admin</a>
            </li>
        @endif
        <li>
            <a href="/home">Home</a>
        </li>

        <li>
            <a href="/about">About</a>
        </li>

        <li>
            <a href="/menu">Menu</a>
        </li>

        <li>
            <a href="/cart">Cart</a>
        </li>

        <li>
            <a href="/orders">Histori Pesanan</a>
        </li>

        @if(session()->has('user_id'))

            <li>
                <a href="/logout">Logout</a>
            </li>

        @else

            <li>
                <a href="/login">Login</a>
            </li>

        @endif

    </ul>

</nav>

@endif

@if(session('success'))

    <div class="alert success">
        {{ session('success') }}
    </div>

@endif

@if(session('error'))

    <div class="alert error">
        {{ session('error') }}
    </div>

@endif

@yield('content')

</body>
</html>