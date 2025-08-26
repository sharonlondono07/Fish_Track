<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FishTrack · Admin</title>    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        /* ==== General ==== */
        body { 
            background: #ffffff; 
            color: #374151; 
            font-family: 'Segoe UI', Roboto, sans-serif;
            min-height: 100vh;
        }

        h1, h2, h3, h4, h5, h6 {
            color: #1f2937;
            font-weight: 600;
        }

        /* ==== Sidebar ==== */
        .sidebar { 
            width: 280px; 
            background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%); 
            position: fixed; 
            top:0; bottom:0; left:0; 
            padding: 1.5rem; 
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            border-right: 1px solid #e2e8f0;
        }
        
        .sidebar h4 {
            font-weight: bold;
            color: #0891b2;
            font-size: 1.5rem;
        }
        
        .sidebar a { 
            color: #64748b; 
            text-decoration: none; 
            display: block; 
            padding: 0.8rem 1.2rem; 
            border-radius: 0.75rem; 
            font-weight: 500;
            transition: all 0.3s ease;
            margin-bottom: 0.5rem;
            border: 1px solid transparent;
        }
        
        .sidebar a.active, 
        .sidebar a:hover { 
            background: linear-gradient(135deg, #0891b2, #06b6d4); 
            color: #ffffff; 
            box-shadow: 0 4px 15px rgba(6, 182, 212, 0.3);
            border-color: #0891b2;
            transform: translateX(5px);
        }

        /* ==== Content ==== */
        .content { 
            margin-left: 300px; 
            padding: 2rem; 
            background: #ffffff;
        }

        .alert {
            border-radius: 1rem;
            font-weight: 500;
            border: none;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        /* ==== Cards ==== */
        .card { 
            background: #ffffff; 
            border: 1px solid #e2e8f0; 
            border-radius: 1rem; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }
        
        .card-header {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border-bottom: 2px solid #0891b2;
            font-weight: 600;
            color: #0891b2;
            border-radius: 1rem 1rem 0 0 !important;
            padding: 1.25rem 1.5rem;
        }
        
        .card-body {
            color: #374151;
            padding: 1.5rem;
        }

        /* ==== Forms ==== */
        .form-control, .form-select { 
            background: #ffffff; 
            color: #374151; 
            border: 2px solid #e2e8f0; 
            border-radius: 0.75rem;
            padding: 0.75rem 1rem;
            font-weight: 500;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #0891b2;
            box-shadow: 0 0 0 0.2rem rgba(8, 145, 178, 0.15);
            background: #ffffff;
            color: #1f2937;
        }

        /* ==== Tables ==== */
        .table { 
            color: #374151; 
            border-radius: 0.75rem;
            overflow: hidden;
        }
        
        .table thead { 
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%); 
            color: #0891b2; 
            font-weight: 600;
        }
        
        .table tbody tr {
            border-bottom: 1px solid #f1f5f9;
            transition: all 0.3s ease;
        }
        
        .table tbody tr:hover {
            background: #f8fafc;
            transform: scale(1.01);
        }

        /* ==== Buttons ==== */
        .btn-primary {
            background: linear-gradient(135deg, #0891b2, #06b6d4);
            border: none;
            border-radius: 0.75rem;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(6, 182, 212, 0.3);
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #06b6d4, #0891b2);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(6, 182, 212, 0.4);
        }

        .btn-outline-primary {
            border: 2px solid #0891b2;
            color: #0891b2;
            border-radius: 0.75rem;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            background: transparent;
        }
        
        .btn-outline-primary:hover {
            background: #0891b2;
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(6, 182, 212, 0.4);
        }

        .btn-outline-light {
            border: 2px solid #0891b2;
            color: #0891b2;
            border-radius: 0.75rem;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-outline-light:hover {
            background: #0891b2;
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(6, 182, 212, 0.4);
        }

        /* ==== Dropdown ==== */
        .dropdown-menu {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        
        .dropdown-item {
            color: #374151;
            border-radius: 0.5rem;
            margin: 0.25rem;
            transition: all 0.3s ease;
        }
        
        .dropdown-item:hover {
            background: linear-gradient(135deg, #0891b2, #06b6d4);
            color: #ffffff;
        }

        /* ==== Badges ==== */
        .badge {
            border-radius: 0.5rem;
            font-weight: 600;
            padding: 0.5rem 0.75rem;
        }

        /* ==== Progress Bars ==== */
        .progress {
            background: #f1f5f9;
            border-radius: 0.5rem;
        }

        .progress-bar {
            background: linear-gradient(135deg, #0891b2, #06b6d4);
        }

        /* ==== Scrollbar ==== */
        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #0891b2, #06b6d4);
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #06b6d4, #0891b2);
        }

        /* ==== Text Colors ==== */
        .text-primary {
            color: #0891b2 !important;
        }

        .text-muted {
            color: #6b7280 !important;
        }

        .text-secondary {
            color: #64748b !important;
        }

        /* ==== Background Colors ==== */
        .bg-primary {
            background: linear-gradient(135deg, #0891b2, #06b6d4) !important;
        }

        .bg-light {
            background: #f8fafc !important;
        }

        /* ==== Border Colors ==== */
        .border-secondary {
            border-color: #e2e8f0 !important;
        }

        /* ==== Sidebar Sections ==== */
        .sidebar-section {
            margin-bottom: 2rem;
        }

        .sidebar-section-title {
            font-size: 0.75rem;
            font-weight: 700;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.75rem;
            padding-left: 1.2rem;
        }

        /* ==== User Info in Sidebar ==== */
        .user-info {
            padding: 1rem;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border-radius: 0.75rem;
            border: 1px solid #e2e8f0;
            margin-bottom: 1.5rem;
        }

        .user-info .user-name {
            color: #0891b2;
            font-weight: 600;
            font-size: 1.1rem;
            margin: 0;
        }

        .user-info .user-role {
            color: #6b7280;
            font-size: 0.875rem;
            margin: 0;
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">🐟 FishTrack</h4>
        </div>
        
        <!-- User Info -->
        <div class="user-info">
            <p class="user-name">{{ auth()->user()->name }}</p>
            <p class="user-role">Administrador</p>
        </div>
        
        <nav>
            <!-- Dashboard -->
            <div class="sidebar-section">
                <div class="sidebar-section-title">Principal</div>
                <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    📊 Dashboard
                </a>
            </div>

            <!-- Gestión de Lotes -->
            <div class="sidebar-section">
                <div class="sidebar-section-title">Gestión de Lotes</div>
                <a class="{{ request()->routeIs('admin.lotes.*') ? 'active' : '' }}" href="{{ route('admin.lotes.index') }}">
                    🎣 Captura y Lotes
                </a>
            </div>

            <!-- Configuración del Sistema -->
            <div class="sidebar-section">
                <div class="sidebar-section-title">Configuración</div>
                <a class="{{ request()->routeIs('admin.system.*') ? 'active' : '' }}" href="{{ route('admin.system.index') }}">
                    ⚙️ Parámetros del Sistema
                </a>
            </div>

            <!-- Reportes y Trazabilidad -->
            <div class="sidebar-section">
                <div class="sidebar-section-title">Reportes</div>
                <a class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}">
                    📊 Reportes
                </a>
                <a class="{{ request()->routeIs('admin.reports.traceability') ? 'active' : '' }}" href="{{ route('admin.reports.traceability') }}">
                    🔍 Trazabilidad
                </a>
            </div>
        </nav>
    </aside>
    
    <!-- Content -->
    <main class="content">
        @if(session('ok'))
        <div class="alert alert-success shadow-sm">{{ session('ok') }}</div>
        @endif
        @if(session('error'))
        <div class="alert alert-danger shadow-sm">{{ session('error') }}</div>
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
