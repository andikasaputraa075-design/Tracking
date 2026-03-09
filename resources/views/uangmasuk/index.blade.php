<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default">

<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>Data Uang Masuk | Zenthercraft</title>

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
        /* custom table styling still needed */
        .table thead th {
            background-color: #203a43 !important;
            text-transform: uppercase;
            font-size: 0.7rem;
            letter-spacing: 0.05em;
            color: #ecf0f1;
            border-top: none !important;
        }

        /* row hover matches global accent */
        .table tbody tr:hover {
            background-color: rgba(255, 126, 95, 0.1) !important;
        }

        .nominal-amount {
            font-size: 0.95rem;
            letter-spacing: -0.02em;
        }

        .btn-add-inc {
            background: #ff7e5f;
            color: white;
            box-shadow: 0 4px 12px rgba(255, 126, 95, 0.3);
            border-radius: 8px;
            padding: 10px 20px;
            border: none;
        }

        .btn-add-inc:hover {
            background: #e76c43;
            color: white;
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

        .badge-soft-primary {
            background-color: #e7e7ff;
            color: #696cff;
            font-weight: 600;
        }

        .action-icon {
            padding: 0.4rem;
            border-radius: 0.4rem;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .action-icon:hover {
            background-color: #f3f4f6;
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
                                <h4 class="fw-bold mb-1">
                                    <span class="text-muted fw-light">Transaksi /</span> Data Uang Masuk
                                </h4>
                                <p class="text-muted small mb-0">Pantau semua histori pendapatan dan saldo masuk Anda.
                                </p>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('uangmasuk.export_excel') }}" class="btn btn-export-excel">
                                    <i class="bx bx-spreadsheet me-1"></i> Export Excel
                                </a>
                                <a href="{{ route('uangmasuk.create') }}" class="btn btn-add-inc">
                                    <i class="bx bx-plus-circle me-1"></i> Tambah Pemasukan
                                </a>
                            </div>
                        </div>

                        <!-- Search Form -->
                        <div class="card mb-4 border-0 shadow-sm">
                            <div class="card-body">
                                <form method="GET" action="{{ route('uangmasuk.index') }}" class="d-flex gap-2">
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
                                        <a href="{{ route('uangmasuk.index') }}" class="btn btn-outline-secondary">
                                            <i class="bx bx-x me-1"></i> Reset
                                        </a>
                                    @endif
                                </form>
                            </div>
                        </div>

                        @if(session('success'))
                        <div class="alert alert-success d-flex align-items-center border-0 shadow-sm mb-4" role="alert">
                            <i class="bx bx-check-circle me-2"></i>
                            <div>{{ session('success') }}</div>
                            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                        @endif

                        <div class="card overflow-hidden">
                            <div
                                class="card-header border-bottom d-flex align-items-center justify-content-between py-3">
                                <h5 class="card-title mb-0">Histori Transaksi</h5>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button"
                                        data-bs-toggle="dropdown">
                                        <i class="bx bx-filter-alt me-1"></i> Filter
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="javascript:void(0);">Terbaru</a>
                                        <a class="dropdown-item" href="javascript:void(0);">Nominal Terbesar</a>
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive text-nowrap">
                                <table class="table table-hover align-middle">
                                    <thead>
                                        <tr>
                                            <th class="ps-4">Detail Transaksi</th>
                                            <th>E-Wallet</th>
                                            <th>Tanggal</th>
                                            <th>Nominal</th>
                                            <th class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="table-border-bottom-0">
                                        @forelse ( $uangmasuk as $data )
                                        <tr>
                                            <td class="ps-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar avatar-sm me-3">
                                                        <span class="avatar-initial rounded-circle bg-label-success">
                                                            <i class="bx bx-down-arrow-alt"></i>
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <span class="fw-semibold d-block text-dark">{{ $data->keterangan
                                                            }}</span>
                                                        <small class="text-muted">Pemasukan Umum</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                @if($data->saldo)
                                                <span class="badge badge-soft-primary px-3 py-2">
                                                    <i class="bx bx-wallet me-1 small"></i> {{
                                                    $data->saldo->nama_e_wallet }}
                                                </span>
                                                @else
                                                <span class="badge bg-label-secondary">Unknown</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="text-muted">
                                                    <i class="bx bx-calendar-event me-1 small"></i>
                                                    {{ \Carbon\Carbon::parse($data->tanggal_uang_masuk)->format('d M Y')
                                                    }}
                                                </div>
                                            </td>
                                            <td>
                                                <strong class="text-success nominal-amount">
                                                    + Rp {{ number_format($data->nominal, 0, ',', '.') }}
                                                </strong>
                                            </td>
                                            <td class="text-center">
                                                <div class="d-flex justify-content-center gap-1">
                                                    <a href="{{ route('uangmasuk.show', $data->id) }}"
                                                        class="action-icon text-info" title="Detail">
                                                        <i class="bx bx-show"></i>
                                                    </a>
                                                    <a href="{{ route('uangmasuk.edit', $data->id) }}"
                                                        class="action-icon text-primary" title="Edit">
                                                        <i class="bx bx-edit-alt"></i>
                                                    </a>
                                                    <form action="{{ route('uangmasuk.destroy', $data->id) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="border-0 bg-transparent action-icon text-danger">
                                                            <i class="bx bx-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-5">
                                                <div class="py-3">
                                                    <i class="bx bx-receipt display-4 text-light"></i>
                                                    <p class="text-muted mt-2">Belum ada data uang masuk.</p>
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