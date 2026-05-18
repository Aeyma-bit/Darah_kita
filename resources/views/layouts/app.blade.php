<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Darah Kita 🩸</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #fff5f5;
            color: #333;
        }

        /* NAVBAR */
        nav {
            background: linear-gradient(135deg, #c0392b, #e74c3c);
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 65px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .nav-brand {
            color: white;
            font-size: 1.5rem;
            font-weight: 700;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .nav-links { display: flex; gap: 1.5rem; list-style: none; }
        .nav-links a {
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
            font-size: 0.95rem;
        }
        .nav-links a:hover { color: white; }

        /* MAIN */
        main { min-height: calc(100vh - 130px); }

        /* FOOTER */
        footer {
            background: #2c2c2c;
            color: #aaa;
            text-align: center;
            padding: 1.2rem;
            font-size: 0.85rem;
        }
        footer span { color: #e74c3c; }

        /* ALERT */
        .alert-success {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            padding: 1rem 1.5rem;
            border-radius: 8px;
            margin: 1rem 2rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
    </style>
</head>
<body>

<nav>
    <a href="{{ route('home') }}" class="nav-brand">
        <i class="fas fa-tint"></i> Darah Kita
    </a>
    <ul class="nav-links">
        <li><a href="{{ route('home') }}"><i class="fas fa-home"></i> Beranda</a></li>
        <li><a href="{{ route('daftar') }}"><i class="fas fa-user-plus"></i> Daftar Donor</a></li>
        <li><a href="{{ route('donor.list') }}"><i class="fas fa-list"></i> Data Donor</a></li>
    </ul>
</nav>

<main>
    @if(session('success'))
        <div class="alert-success">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @yield('content')
</main>

<footer>
    <p>❤️ <span>Darah Kita</span> — Satu Tetes Darahmu, Nyawa Bagi Sesama &copy; {{ date('Y') }}</p>
</footer>

</body>
</html>