<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FishTrack · Aprendiz</title>    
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

        /* ==== Welcome Card ==== */
        .welcome-card {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border: 2px solid #0891b2;
            border-radius: 1.5rem;
            padding: 3rem 2rem;
            margin-bottom: 2rem;
            text-align: center;
            box-shadow: 0 8px 25px rgba(8, 145, 178, 0.15);
            position: relative;
            overflow: hidden;
        }

        .welcome-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, transparent 30%, rgba(8, 145, 178, 0.05) 50%, transparent 70%);
            animation: shimmer 3s infinite;
        }

        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }

        .welcome-icon {
            font-size: 4rem;
            margin-bottom: 1.5rem;
            filter: drop-shadow(0 0 10px rgba(8, 145, 178, 0.3));
        }

        .stats-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            padding: 2rem 1.5rem;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            position: relative;
            overflow: hidden;
        }

        .stats-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #0891b2, #06b6d4);
        }

        .stats-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 30px rgba(8, 145, 178, 0.2);
            border-color: #0891b2;
        }

        .stats-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #0891b2;
            margin-bottom: 0.5rem;
        }

        .stats-label {
            color: #6b7280;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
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

        .btn-outline-primary:disabled {
            border-color: #d1d5db;
            color: #9ca3af;
            cursor: not-allowed;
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
    </style>
</head>

<body>
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">🐟 FishTrack</h4>
            <div class="dropdown">
                <button class="btn btn-link text-dark p-0" type="button" data-bs-toggle="dropdown">
                    👤 {{ auth()->user()->name }}
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Perfil</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">Cerrar Sesión</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
        <nav class="d-grid gap-2">
            <a class="active" href="{{ route('aprendiz.dashboard') }}">
                📊 Dashboard
            </a>
            <a href="#" class="text-muted">
                📚 Aprendizaje
            </a>
            <a href="#" class="text-muted">
                📝 Tareas
            </a>
            <a href="#" class="text-muted">
                📈 Progreso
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

        <!-- Welcome Card -->
        <div class="welcome-card">
            <div class="welcome-icon">🎓</div>
            <h2>¡Bienvenido, {{ auth()->user()->name }}!</h2>
            <p class="text-muted mb-0">Panel de Aprendiz - Sistema FishTrack</p>
        </div>

        <!-- Stats Row -->
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-number">0</div>
                    <div class="stats-label">Lotes Asignados</div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-number">0</div>
                    <div class="stats-label">Tareas Completadas</div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-number">0</div>
                    <div class="stats-label">Horas de Práctica</div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-number">0%</div>
                    <div class="stats-label">Progreso General</div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="card">
            <div class="card-header">
                <strong>Actividad Reciente</strong>
            </div>
            <div class="card-body">
                <div class="text-center text-muted py-4">
                    <div class="mb-3">📋</div>
                    <p>No hay actividad reciente</p>
                    <small>Las actividades aparecerán aquí cuando comiences a trabajar en el sistema</small>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card mt-4">
            <div class="card-header">
                <strong>Acciones Rápidas</strong>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="d-grid">
                            <button class="btn btn-outline-primary" disabled>
                                📚 Ver Tutoriales
                            </button>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-grid">
                            <button class="btn btn-outline-primary" disabled>
                                📝 Tomar Notas
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>