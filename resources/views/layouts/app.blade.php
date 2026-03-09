<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <title>{{ config('app.name', 'ZentherCraft') }}</title>

    <link rel="dns-prefetch" href="//fonts.bunny.net" />
    <link href="https://fonts.bunny.net/css?family=Nunito:400,600,700" rel="stylesheet" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

    <style>
        /* Menggunakan Flexbox untuk memaksa footer ke bawah */
        html,
        body {
            height: 100%;
            margin: 0;
            background-color: #0b1120;
            /* Warna background gelap senada dashboard */
            font-family: 'Nunito', sans-serif;
        }

        #app {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            /* Tinggi minimal 100% layar */
        }

        /* Bagian konten akan mengambil semua ruang kosong yang tersedia */
        main {
            flex: 1 0 auto;
            color: #ffffff;
        }

        /* Styling Navbar */
        .navbar {
            background-color: #111827 !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .navbar-brand,
        .nav-link {
            color: #f8fafc !important;
        }

        /* Styling Footer Baru */
        .custom-footer {
            flex-shrink: 0;
            /* Mencegah footer menciut */
            background-color: #111827;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding: 20px 0;
            color: #94a3b8;
        }

        .footer-link {
            text-decoration: none;
            color: #38bdf8;
            font-weight: 600;
            transition: 0.3s;
        }

        .footer-link:hover {
            color: #f472b6;
        }

        .heart {
            color: #ef4444;
            display: inline-block;
            animation: beat .25s infinite alternate;
        }

        @keyframes beat {
            to {
                transform: scale(1.2);
            }
        }

        .system-badge {
            background: rgba(56, 189, 248, 0.1);
            color: #38bdf8;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            border: 1px solid rgba(56, 189, 248, 0.2);
        }
    </style>
</head>

<body>
    <div id="app">
        <nav class="navbar navbar-expand-md shadow-sm">
            <div class="container">
                <a class="navbar-brand fw-bold" href="{{ url('/') }}">
                    {{ config('app.name', 'ZentherCraft') }}
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent">
                    <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto">
                        @guest
                        @if (Route::has('login'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Login</a>
                        </li>
                        @endif
                        @if (Route::has('register'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">Register</a>
                        </li>
                        @endif
                        @else
                        <li class="nav-item dropdown">
                            <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button"
                                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                {{ Auth::user()->name }}
                            </a>
                            <div class="dropdown-menu dropdown-menu-end">
                                <a class="dropdown-item" href="{{ route('logout') }}"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    Logout
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </div>
                        </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            <div class="container">
                @yield('content')
            </div>
        </main>
        <footer class="custom-footer">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6 text-center text-md-start mb-2 mb-md-0">
                        <span>
                            &copy; <script>
                                document.write(new Date().getFullYear())
                            </script>
                            made with <span class="heart">❤</span> by
                            <a href="#" class="footer-link">ZentherCraft</a>
                        </span>
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <span class="system-badge">Financial Management System</span>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>