<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - Mini Katalog UMKM')</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f7f6;
            color: #26332b;
        }

        .navbar {
            background: #1f653e;
            color: white;
            padding: 18px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.12);
        }

        .brand {
            font-size: 21px;
            font-weight: bold;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .nav-menu a {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        .nav-menu a:hover {
            color: #bfffcd;
        }

        .logout button {
            background: white;
            color: #1f653e;
            border: none;
            padding: 9px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }

        main {
            padding: 30px 35px;
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="brand">Mini Katalog UMKM</div>

        <div class="nav-menu">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>

            <a href="{{ route('admin.items.index') }}">Kelola Produk</a>

            <a href="{{ route('admin.contacts.index') }}">Pesan Masuk</a>

            <form action="{{ route('logout') }}" method="POST" class="logout">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

</body>
</html>