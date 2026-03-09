<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default">

<head>
  <meta charset="utf-8" />
  <meta name="viewport"
    content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

  <title>Data Saldo | Zenthercraft</title>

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
    .card {
      border: none;
      box-shadow: 0 0.125rem 0.5rem rgba(161, 172, 184, 0.15);
      border-radius: 0.75rem;
    }

    .table thead th {
      background-color: #f9fafb;
      text-transform: uppercase;
      font-size: 0.7rem;
      letter-spacing: 0.05em;
      color: #566a7f;
      border-top: none !important;
    }

    .wallet-icon {
      width: 38px;
      height: 38px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 10px;
      background-color: #e7e7ff;
      color: #696cff;
    }

    .total-amount {
      font-weight: 700;
      color: #32475c;
      font-size: 1rem;
    }

    .action-btn {
      width: 32px;
      height: 32px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border-radius: 6px;
      transition: all 0.2s;
      background-color: #f5f5f9;
      color: #697a8d;
    }

    .action-btn:hover {
      background-color: #696cff;
      color: #fff;
    }

    /* Tombol Custom */
    .btn-export-excel {
      background: #71dd37;
      color: white;
      border: none;
      box-shadow: 0 4px 12px rgba(113, 221, 55, 0.3);
      border-radius: 8px;
    }

    .btn-export-excel:hover {
      background: #64c431;
      color: white;
      transform: translateY(-1px);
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
                <h4 class="fw-bold mb-1">Manajemen Saldo</h4>
                <p class="text-muted small mb-0">Kelola dan pantau ketersediaan saldo di setiap E-Wallet Anda.</p>
              </div>
              <div class="d-flex gap-2">
                <a href="{{ route('saldo.export_excel') }}" class="btn btn-export-excel d-flex align-items-center">
                  <i class="bx bx-spreadsheet me-1"></i> Export Excel
                </a>
                <a href="{{ route('saldo.create') }}" class="btn btn-primary shadow-sm d-flex align-items-center">
                  <i class="bx bx-plus-circle me-1"></i> Tambah Akun Wallet
                </a>
              </div>
            </div>

            <!-- Search Form -->
            <div class="card mb-4 border-0 shadow-sm">
              <div class="card-body">
                <form method="GET" action="{{ route('saldo.index') }}" class="d-flex gap-2">
                  <div class="input-group flex-grow-1">
                    <span class="input-group-text border-0 bg-light">
                      <i class="bx bx-search"></i>
                    </span>
                    <input type="text" name="search" class="form-control border-0 bg-light" 
                           placeholder="Cari nama e-wallet..." 
                           value="{{ request('search') }}">
                  </div>
                  <button type="submit" class="btn btn-primary" style="background: #ff7e5f; border: none;">
                    <i class="bx bx-search me-1"></i> Cari
                  </button>
                  @if(request('search'))
                    <a href="{{ route('saldo.index') }}" class="btn btn-outline-secondary">
                      <i class="bx bx-x me-1"></i> Reset
                    </a>
                  @endif
                </form>
              </div>
            </div>

            <div class="card overflow-hidden">
              <div class="card-header border-bottom d-flex align-items-center justify-content-between py-3">
                <h5 class="m-0 me-2 text-primary"><i class="bx bx-list-ul me-1"></i> Daftar E-Wallet</h5>
              </div>

              <div class="table-responsive text-nowrap">
                <table class="table table-hover align-middle">
                  <thead>
                    <tr>
                      <th class="ps-4" width="80">No</th>
                      <th>Nama E-Wallet</th>
                      <th>Total Saldo</th>
                      <th class="text-center">Aksi</th>
                    </tr>
                  </thead>
                  <tbody class="table-border-bottom-0">
                    @php $no = 1; @endphp
                    @forelse ( $saldo as $data )
                    <tr>
                      <td class="ps-4 fw-bold text-muted">{{ $no++ }}</td>
                      <td>
                        <div class="d-flex align-items-center">
                          <div class="wallet-icon me-3">
                            <i class="bx bx-wallet fs-4"></i>
                          </div>
                          <span class="fw-semibold text-dark">{{ $data->nama_e_wallet }}</span>
                        </div>
                      </td>
                      <td>
                        <span class="total-amount">
                          Rp {{ number_format($data->total, 0, ',', '.') }}
                        </span>
                      </td>
                      <td class="text-center">
                        <div class="d-flex justify-content-center gap-2">
                          <a href="{{ route('saldo.show', $data->id) }}" class="action-btn" title="Detail">
                            <i class="bx bx-show-alt"></i>
                          </a>
                          <a href="{{ route('saldo.edit', $data->id) }}" class="action-btn" title="Edit">
                            <i class="bx bx-edit-alt"></i>
                          </a>
                          <form action="{{ route('saldo.destroy', $data->id) }}" method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus data wallet ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="action-btn border-0 text-danger" title="Hapus">
                              <i class="bx bx-trash"></i>
                            </button>
                          </form>
                        </div>
                      </td>
                    </tr>
                    @empty
                    <tr>
                      <td colspan="4" class="text-center py-5">
                        <div class="py-3">
                          <i class="bx bx-ghost display-4 text-light"></i>
                          <p class="text-muted mt-2">Data saldo belum tersedia.</p>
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