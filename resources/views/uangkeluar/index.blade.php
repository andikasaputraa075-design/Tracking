<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default">

<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>Data Uang Keluar | Zenthercraft</title>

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

    <style>
        /* dark-theme overrides specific to pengeluaran page */
        .table thead th {
            background-color: #203a43 !important;
            text-transform: uppercase;
            font-size: 0.7rem;
            letter-spacing: 0.05em;
            color: #ecf0f1;
            border-top: none !important;
        }

        .table tbody tr:hover {
            background-color: rgba(255, 126, 95, 0.1) !important;
        }

        .nominal-amount {
            font-size: 0.95rem;
            letter-spacing: -0.02em;
        }

        .btn-add-exp {
            background: #ff7e5f;
            border: none;
            box-shadow: 0 4px 12px rgba(255, 126, 95, 0.3);
            border-radius: 8px;
            padding: 10px 20px;
        }

        .btn-add-exp:hover {
            background: #e76c43;
            box-shadow: 0 6px 15px rgba(255, 126, 95, 0.4);
            transform: translateY(-1px);
        }

        .btn-export-excel {
            background: #71dd37;
            color: white;
            border: none;
            box-shadow: 0 4px 12px rgba(113, 221, 55, 0.3);
            border-radius: 8px;
            padding: 10px 20px;
        }

        .btn-export-excel:hover {
            background: #64c431;
            color: white;
            box-shadow: 0 6px 15px rgba(113, 221, 55, 0.4);
            transform: translateY(-1px);
        }

        .badge-wallet-out {
            background-color: #44241f !important;
            color: #ff7e5f !important;
            border: 1px solid #ff7e5f;
            padding: 0.5em 1em;
        }

        .action-btn {
            width: 35px;
            height: 35px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            transition: 0.2s;
            background: #203a43;
            border: 1px solid #1a2833;
        }

        .action-btn:hover {
            background: #ff7e5f;
            color: #2c3e50;
        }
    </style>

    <script src="{{ asset('assets/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('assets/js/config.js') }}"></script>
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
                            <div>
                                <h4 class="fw-bold mb-1">Manajemen Pengeluaran</h4>
                                <p class="text-muted mb-0">Lacak dan kendalikan pengeluaran dana Anda</p>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('uangkeluar.export_excel') }}" class="btn btn-export-excel">
                                    <i class="bx bx-spreadsheet me-1"></i> Export Excel
                                </a>
                                <a href="{{ route('uangkeluar.create') }}"
                                    class="btn btn-danger btn-add-exp text-white">
                                    <i class="bx bx-minus-circle me-1"></i> Buat Pengeluaran Baru
                                </a>
                            </div>
                        </div>

                        <!-- Search Form -->
                        <div class="card mb-4 border-0 shadow-sm">
                            <div class="card-body">
                                <form method="GET" action="{{ route('uangkeluar.index') }}" class="d-flex gap-2">
                                    <div class="input-group flex-grow-1">
                                        <span class="input-group-text border-0 bg-light">
                                            <i class="bx bx-search"></i>
                                        </span>
                                        <input type="text" name="search" class="form-control border-0 bg-light" 
                                               placeholder="Cari keterangan atau e-wallet..." 
                                               value="{{ request('search') }}">
                                    </div>
                                    <button type="submit" class="btn btn-primary" style="background: #ff7e5f; border: none;">
                                        <i class="bx bx-search me-1"></i> Cari
                                    </button>
                                    @if(request('search'))
                                        <a href="{{ route('uangkeluar.index') }}" class="btn btn-outline-secondary">
                                            <i class="bx bx-x me-1"></i> Reset
                                        </a>
                                    @endif
                                </form>
                            </div>
                        </div>

                        @if(session('success'))
                        <div class="alert alert-danger alert-dismissible border-0 shadow-sm d-flex align-items-center mb-4"
                            role="alert">
                            <i class="bx bx-info-circle me-2"></i>
                            <div>{{ session('success') }}</div>
                            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                        @endif

                        <div class="card overflow-hidden">
                            <div class="table-responsive text-nowrap">
                                <table class="table table-hover align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th class="ps-4">Keterangan</th>
                                            <th>E-Wallet / Sumber</th>
                                            <th>Tanggal Transaksi</th>
                                            <th>Nominal</th>
                                            <th class="text-center">Tindakan</th>
                                        </tr>
                                    </thead>
                                    <tbody class="table-border-bottom-0">
                                        @forelse ( $uangkeluar as $data )
                                        <tr>
                                            <td class="ps-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar avatar-sm me-3">
                                                        <span class="avatar-initial rounded-circle bg-label-danger">
                                                            <i class="bx bx-cart-alt"></i>
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <p class="transaction-title">{{ $data->keterangan }}</p>
                                                        <small class="text-muted">Debit</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                @if($data->saldo)
                                                <span class="badge badge-wallet-out">
                                                    <i class="bx bx-credit-card-front me-1"></i> {{
                                                    $data->saldo->nama_e_wallet }}
                                                </span>
                                                @else
                                                <span class="badge bg-label-secondary">Tidak Diketahui</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex flex-column">
                                                    <span class="text-dark">{{
                                                        \Carbon\Carbon::parse($data->tanggal_uang_keluar)->format('d M,
                                                        Y') }}</span>
                                                    <small class="text-muted">{{
                                                        \Carbon\Carbon::parse($data->tanggal_uang_keluar)->format('H:i')
                                                        }} WIB</small>
                                                </div>
                                            </td>
                                            <td>
                                                <strong class="text-danger fs-6">
                                                    - Rp {{ number_format($data->nominal, 0, ',', '.') }}
                                                </strong>
                                            </td>
                                            <td class="text-center">
                                                <div class="d-flex justify-content-center gap-2">
                                                    <a href="{{ route('uangkeluar.show', $data->id) }}"
                                                        class="action-btn text-info" title="Lihat Detail">
                                                        <i class="bx bx-show"></i>
                                                    </a>
                                                    <a href="{{ route('uangkeluar.edit', $data->id) }}"
                                                        class="action-btn text-warning" title="Ubah Data">
                                                        <i class="bx bx-edit-alt"></i>
                                                    </a>
                                                    <form action="{{ route('uangkeluar.destroy', $data->id) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus catatan ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="action-btn text-danger border-0"
                                                            title="Hapus">
                                                            <i class="bx bx-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-5">
                                                <div class="py-4">
                                                    <i class="bx bx-search-alt display-1 text-light"></i>
                                                    <h5 class="mt-3 text-muted">Data Tidak Ditemukan</h5>
                                                    <p class="text-muted">Anda belum memiliki catatan pengeluaran saat
                                                        ini.</p>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    @include('layouts.components.footer')
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/menu.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
</body>

</html>