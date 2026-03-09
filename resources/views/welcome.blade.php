<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'ZentherCraft') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">

        <style>
            body {
                background: linear-gradient(135deg, #0f2027 0%, #203a43 50%, #2c5364 100%);
                min-height: 100vh;
                font-family: 'Public Sans', sans-serif;
                color: #ecf0f1;
            }

            .hero-section {
                display: flex;
                align-items: center;
                justify-content: center;
                min-height: 90vh;
                padding: 40px 20px;
            }

            .hero-content {
                max-width: 800px;
                text-align: center;
            }

            .hero-title {
                font-size: 4rem;
                font-weight: 700;
                margin-bottom: 20px;
                background: linear-gradient(135deg, #ff7e5f 0%, #feb47b 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }

            .hero-subtitle {
                font-size: 1.5rem;
                color: #b0c4de;
                margin-bottom: 30px;
                font-weight: 300;
                letter-spacing: 0.5px;
            }

            .hero-description {
                font-size: 1.1rem;
                color: #c0d8e8;
                margin-bottom: 40px;
                line-height: 1.8;
            }

            .btn-group-hero {
                display: flex;
                gap: 15px;
                justify-content: center;
                flex-wrap: wrap;
                margin-bottom: 60px;
            }

            .btn-primary-custom,
            .btn-secondary-custom {
                padding: 12px 30px;
                font-size: 1rem;
                font-weight: 600;
                border-radius: 8px;
                transition: all 0.3s ease;
                text-decoration: none;
                display: inline-block;
            }

            .btn-primary-custom {
                background: linear-gradient(135deg, #ff7e5f 0%, #feb47b 100%);
                color: #2c3e50;
                border: none;
            }

            .btn-primary-custom:hover {
                transform: translateY(-2px);
                box-shadow: 0 10px 25px rgba(255, 126, 95, 0.4);
                color: #2c3e50;
            }

            .btn-secondary-custom {
                background: transparent;
                color: #ecf0f1;
                border: 2px solid #ff7e5f;
            }

            .btn-secondary-custom:hover {
                background: rgba(255, 126, 95, 0.1);
                color: #feb47b;
            }

            .features {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 30px;
                margin-bottom: 60px;
            }

            .feature-card {
                background: rgba(32, 58, 67, 0.5);
                backdrop-filter: blur(10px);
                padding: 30px;
                border-radius: 12px;
                border: 1px solid rgba(255, 126, 95, 0.2);
                text-align: center;
            }

            .feature-icon {
                font-size: 3rem;
                margin-bottom: 15px;
            }

            .feature-title {
                font-size: 1.2rem;
                font-weight: 600;
                margin-bottom: 10px;
                color: #ff7e5f;
            }

            .feature-text {
                color: #b0c4de;
                font-size: 0.95rem;
            }

            header {
                padding: 20px 40px;
                position: relative;
                z-index: 10;
            }

            header nav {
                display: flex;
                gap: 20px;
                justify-content: center;
            }

            header a {
                color: #ecf0f1;
                text-decoration: none;
                font-weight: 500;
                padding: 8px 16px;
                border-radius: 6px;
                transition: all 0.3s ease;
            }

            header a:hover {
                background: rgba(255, 126, 95, 0.2);
                color: #ff7e5f;
            }

            footer {
                border-top: 1px solid rgba(255, 126, 95, 0.2);
                padding: 30px 20px;
                text-align: center;
                color: #b0c4de;
                margin-top: auto;
            }

            .heart-beat {
                display: inline-block;
                color: #ff7e5f;
                animation: heartbeat 1.5s infinite;
            }

            @keyframes heartbeat {
                0%, 100% { transform: scale(1); }
                50% { transform: scale(1.2); }
            }
        </style>
    </head>
    <body class="d-flex flex-column">
        <header>
            <nav>
                @auth
                    <a href="{{ url('/home') }}">Dashboard</a>
                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                @else
                    <a href="{{ route('login') }}">Login</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}">Register</a>
                    @endif
                @endauth
            </nav>
        </header>

        <main class="hero-section flex-grow-1">
            <div class="hero-content">
                <h1 class="hero-title">⚡ ZentherCraft</h1>
                <p class="hero-subtitle">Financial Management System</p>
                <p class="hero-description">
                    Kelola keuangan Anda dengan lebih mudah dan efisien. Pantau pemasukan, pengeluaran, dan saldo Anda secara real-time dengan dashboard yang intuitif.
                </p>

                <div class="btn-group-hero">
                    @auth
                        <a href="{{ url('/home') }}" class="btn-primary-custom">Buka Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn-primary-custom">Masuk Sekarang</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn-secondary-custom">Buat Akun Baru</a>
                        @endif
                    @endauth
                </div>

                <div class="features">
                    <div class="feature-card">
                        <div class="feature-icon">💰</div>
                        <div class="feature-title">Kelola Saldo</div>
                        <p class="feature-text">Track semua aset keuangan Anda dengan akurat</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">📊</div>
                        <div class="feature-title">Analisis Transaksi</div>
                        <p class="feature-text">Lihat laporan detail pemasukan dan pengeluaran</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">🔐</div>
                        <div class="feature-title">Aman & Terpercaya</div>
                        <p class="feature-text">Data Anda dilindungi dengan keamanan terbaik</p>
                    </div>
                </div>
            </div>
        </main>

        <footer>
            <p>&copy; {{ date('Y') }} Made with <span class="heart-beat">❤</span> by <strong>ZentherCraft</strong></p>
            <small style="color: #707070;">Financial Management System v1.0.4</small>
        </footer>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    </body>
</html>