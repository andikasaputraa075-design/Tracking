<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default">

<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>Admin Dashboard | Zenthercraft</title>

    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/favicon/favicon.ico') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap"
        rel="stylesheet" />

    <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/boxicons.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/core.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/theme-default.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />

    <script src="{{ asset('assets/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('assets/js/config.js') }}"></script>

    <style>
        /* Layout untuk memastikan footer di bawah */
        html,
        body {
            height: 100%;
        }

        .layout-wrapper {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .layout-container {
            display: flex;
            flex: 1;
        }

        .layout-page {
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .content-wrapper {
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .container-xxl {
            flex: 1;
        }

        footer {
            margin-top: auto;
            flex-shrink: 0;
        }
    </style>
</head>

<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            @include('layouts.components.sidebar')

            <div class="layout-page">
                @include('layouts.components.navbar')

                <div class="content-wrapper">

                    <div class="container-xxl flex-grow-1 container-p-y">

                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <h4 class="fw-bold py-3 mb-0">Admin Panel</h4>
                            <span class="badge bg-label-primary">{{ date('d M Y') }}</span>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-3 mb-3">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <h5 class="card-title text-muted">Total Pengguna</h5>
                                        <h3 class="fw-bold">{{ $totalUsers }}</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <h5 class="card-title text-muted">Total Saldo</h5>
                                        <h3 class="fw-bold text-primary">Rp {{ number_format($totalSaldo,0,',','.') }}
                                        </h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <h5 class="card-title text-muted">Total Pemasukan</h5>
                                        <h3 class="fw-bold text-success">Rp {{ number_format($totalMasuk,0,',','.') }}
                                        </h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <h5 class="card-title text-muted">Total Pengeluaran</h5>
                                        <h3 class="fw-bold text-danger">Rp {{ number_format($totalKeluar,0,',','.') }}
                                        </h3>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title mb-3">System Overview</h5>
                                        <div class="row">
                                            <div class="col-md-6 border-end">
                                                <p>Total Transaksi: <strong>{{ $totalTransaksi }}</strong></p>
                                                <p>Total Saldo: <strong>Rp {{ number_format($totalSaldo,0,',','.')
                                                        }}</strong></p>
                                            </div>
                                            <div class="col-md-6 ps-md-4">
                                                <p>Rasio Masuk/Keluar: <strong>{{ $totalKeluar > 0 ? round($totalMasuk /
                                                        $totalKeluar, 2) : 'N/A' }}</strong></p>
                                                <p>Pengguna Aktif: <strong>{{ $totalUsers }}</strong></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    @include('layouts.components.footer')
                    <div class="content-backdrop fade"></div>
                </div>
            </div>
        </div>

        <div class="layout-overlay layout-menu-toggle"></div>
    </div>

    <script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/menu.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
</body>

</html>