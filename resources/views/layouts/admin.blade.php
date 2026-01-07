<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title','Admin Afsan')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="/images/favicon.png"/>

    {{-- Bootstrap & Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    {{-- Tailwind --}}
    @vite(['resources/css/app.css','resources/js/app.js'])

    <style>
        :root {
            --bg-sidebar: #0b2e25;
            --primary: #10b981;
            --primary-soft: #064e3b;
            --text-main: #ecfdf5;
            --text-muted: #a7f3d0;
        }

        body {
            font-family: Inter, system-ui, sans-serif;
        }

        /* Sidebar wrapper */
        .admin-sidebar {
            width: 260px;
            min-height: 100vh;
            background: var(--bg-sidebar);
            padding: 24px;
        }

        .admin-sidebar a {
            color: var(--text-main);
            text-decoration: none;
            padding: 12px 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-radius: 10px;
            margin-bottom: 6px;
            transition: .2s;
        }

        .admin-sidebar a:hover,
        .admin-sidebar a.active {
            background: var(--primary-soft);
            color: var(--primary);
        }
    </style>
</head>

<body class="bg-slate-900 text-slate-100">

<div class="flex min-h-screen">

    {{-- ================== SIDEBAR ================== --}}
    @include('admin.partials.sidebar')

    {{-- ================== MAIN CONTENT ================== --}}
    <main class="flex-1 px-8 py-6">

        {{-- TOPBAR --}}
        <div class="flex justify-end mb-6">
            <div class="dropdown">
                <button class="btn btn-outline-success dropdown-toggle"
                        data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle me-2"></i>
                    {{ auth()->user()->name }}
                </button>

                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item" href="{{ route('profile.edit') }}">
                            <i class="bi bi-person me-2"></i> Profile
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="dropdown-item text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>

        {{-- PAGE CONTENT --}}
        @yield('content')

    </main>

</div>

{{-- JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

{{-- GLOBAL CONFIRM HANDLER (SweetAlert2) --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.js-confirm-form').forEach((form) => {
    form.addEventListener('submit', (e) => {
      e.preventDefault();

      const title = form.dataset.title || 'Konfirmasi';
      const text = form.dataset.text || '';
      const icon = form.dataset.icon || 'warning';
      const confirmText = form.dataset.confirmText || 'Oke';

      Swal.fire({
        title: title,
        text: text,
        icon: icon,
        showCancelButton: true,
        confirmButtonText: confirmText,
        cancelButtonText: 'Batal',
        reverseButtons: true
      }).then((result) => {
        if (result.isConfirmed) form.submit();
      });
    });
  });
});
</script>

{{-- FLASH SweetAlert2 --}}
@if(session('success'))
<script>
Swal.fire({
  icon: 'success',
  title: 'Berhasil',
  text: @json(session('success')),
  confirmButtonColor: '#10b981'
});
</script>
@endif

@if(session('error'))
<script>
Swal.fire({
  icon: 'error',
  title: 'Gagal',
  text: @json(session('error')),
  confirmButtonColor: '#ef4444'
});
</script>
@endif

{{-- PAGE-SPECIFIC SCRIPTS --}}
@stack('scripts')

</body>
</html>
