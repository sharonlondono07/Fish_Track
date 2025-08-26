<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FishTrack · Admin</title>    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* ==== General ==== */
        body { 
            background: #0b1220; 
            color: #f1f5f9; 
            font-family: 'Segoe UI', Roboto, sans-serif;
        }

        h1, h2, h3, h4, h5, h6 {
            color: #fff;
            font-weight: 600;
        }

        /* ==== Sidebar ==== */
        .sidebar { 
            width: 260px; 
            background: #111827; 
            position: fixed; 
            top:0; bottom:0; left:0; 
            padding: 1rem; 
            box-shadow: 2px 0 10px rgba(0,0,0,0.5);
        }
        .sidebar h4 {
            font-weight: bold;
            color: #38bdf8;
        }
        .sidebar a { 
            color:#cbd5e1; 
            text-decoration:none; 
            display:block; 
            padding:.7rem 1rem; 
            border-radius:.5rem; 
            font-weight: 500;
            transition: all 0.3s;
        }
        .sidebar a.active, 
        .sidebar a:hover { 
            background: linear-gradient(90deg, #2563eb, #38bdf8); 
            color:#fff; 
            box-shadow: 0 2px 6px rgba(37,99,235,0.4);
        }

        /* ==== Content ==== */
        .content { 
            margin-left: 280px; 
            padding: 2rem; 
        }

        .alert {
            border-radius: .75rem;
            font-weight: 500;
        }

        /* ==== Cards ==== */
        .card { 
            background:#1e293b; 
            border: none; 
            border-radius: 1rem; 
            box-shadow: 0 4px 12px rgba(0,0,0,0.4);
        }
        .card-header {
            background: transparent;
            border-bottom: 1px solid #334155;
            font-weight: 600;
            color: #38bdf8;
        }
        .card-body {
            color: #f1f5f9;
        }

        /* ==== Forms ==== */
        .form-control, .form-select { 
            background:#0f172a; 
            color:#f1f5f9; 
            border: 1px solid #334155; 
            border-radius: .6rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: #38bdf8;
            box-shadow: 0 0 6px rgba(56,189,248,0.5);
        }

        /* ==== Tables ==== */
        .table { color:#f1f5f9; }
        .table thead { 
            background: #1e293b; 
            color:#94a3b8; 
        }
        .table tbody tr:hover {
            background: #334155;
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <aside class="sidebar">
        <h4 class="mb-4">🐟 FishTrack</h4>
        <nav class="d-grid gap-2">
            <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                📊 Dashboard
            </a>
            <a class="{{ request()->routeIs('admin.lotes.*') ? 'active' : '' }}" href="{{ route('admin.lotes.index') }}">
                🎣 Captura y Lotes
            </a>
            <a class="{{ request()->routeIs('admin.reportes.*') ? 'active' : '' }}" href="{{ route('admin.reportes.index') }}">
                📑 Reportes
            </a>
        </nav>
    </aside>
    
    <!-- Content -->
    <main class="content">
        @if(session('ok'))
        <div class="alert alert-success shadow-sm">{{ session('ok') }}</div>
        @endif
        @if($errors->any())
        <div class="alert alert-danger shadow-sm">
            <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
        @endif

        @yield('content')
    </main>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
