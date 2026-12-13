<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Mini Katalog UMKM')</title>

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

        .public-navbar {
            background: #1f653e;
            color: white;
            padding: 18px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.12);
        }

        .public-brand {
            color: white;
            font-size: 22px;
            font-weight: bold;
            text-decoration: none;
        }

        .public-nav-links {
            display: flex;
            gap: 25px;
        }

        .public-nav-links a {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        .public-nav-links a:hover {
            color: #bfffcd;
        }

        .public-main {
            min-height: 75vh;
            padding: 35px 6%;
        }

        .public-footer {
            background: #174c30;
            color: white;
            text-align: center;
            padding: 22px;
            font-size: 13px;
        }

        @media (max-width: 600px) {
            .public-navbar {
                padding: 16px 5%;
                flex-direction: column;
                gap: 15px;
            }

            .public-nav-links {
                gap: 18px;
            }

            .public-main {
                padding: 25px 5%;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

    <nav class="public-navbar">
        <a href="{{ route('public.items.index') }}" class="public-brand">
            Mini Katalog UMKM
        </a>

        <div class="public-nav-links">
            <a href="{{ route('public.items.index') }}">Beranda</a>
            <a href="{{ route('public.contact') }}">Kontak</a>
            <a href="{{ route('login') }}">Admin</a>
        </div>
    </nav>

    <main class="public-main">
        @yield('content')
    </main>

    <footer class="public-footer">
        &copy; {{ date('Y') }} Mini Katalog UMKM.
        Mendukung Produk Lokal Indonesia.
    </footer>

</body>
</html>