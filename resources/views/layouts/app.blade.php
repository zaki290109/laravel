<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Creativemu Academy')</title>
    <meta name="description" content="@yield('meta_description', 'Creativemu Academy menyediakan program pelatihan dan pengembangan keterampilan digital.')">
    <meta name="keywords" content="@yield('meta_keywords', 'Creativemu Academy, pelatihan digital, pengembangan keterampilan')">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Creativemu Academy">
    <link rel="canonical" href="@yield('canonical_url', url()->current())">

    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="Creativemu Academy">
    <meta property="og:title" content="@yield('title', 'Creativemu Academy')">
    <meta property="og:description" content="@yield('meta_description', 'Creativemu Academy menyediakan program pelatihan dan pengembangan keterampilan digital.')">
    <meta property="og:url" content="@yield('canonical_url', url()->current())">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'Creativemu Academy')">
    <meta name="twitter:description" content="@yield('meta_description', 'Creativemu Academy menyediakan program pelatihan dan pengembangan keterampilan digital.')">

    <style>
        * { box-sizing: border-box; }
        body { font-family: sans-serif; background: #f3f4f6; margin: 0; color: #111827; }

        .navbar { background: #1f2937; color: #fff; padding: .75rem 1.5rem; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { color: #fff; text-decoration: none; margin-right: 1rem; }
        .navbar .brand { font-weight: bold; }
        .navbar form { display: inline; margin: 0; }
        .navbar button { background: #dc2626; color: #fff; border: 0; border-radius: 4px; padding: .4rem .8rem; cursor: pointer; }

        .container { max-width: 960px; margin: 2rem auto; padding: 0 1rem; }
        .card { background: #fff; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,.1); }

        .alert { padding: .75rem 1rem; border-radius: 4px; margin-bottom: 1rem; }
        .alert-success { background: #dcfce7; color: #166534; }
        .alert-error { background: #fee2e2; color: #991b1b; }

        label { display: block; margin-bottom: .25rem; font-size: .9rem; }
        input[type=email], input[type=password], input[type=text] { width: 100%; padding: .5rem; margin-bottom: 1rem; }
        .btn { width: 100%; padding: .6rem; background: #2563eb; color: #fff; border: 0; border-radius: 4px; cursor: pointer; }
        .error { color: #dc2626; font-size: .9rem; margin-bottom: 1rem; }
    </style>

    @stack('styles')
</head>
<body>

    <nav class="navbar">
        <div>
            <a href="/" class="brand">Laraveltest</a>
            @auth
                <a href="{{ route('dashboard') }}">Dashboard</a>
            @endauth
        </div>

        <div>
            @auth
                <span style="margin-right:1rem">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}">Login</a>
            @endauth
        </div>
    </nav>

    <main class="container">
        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>