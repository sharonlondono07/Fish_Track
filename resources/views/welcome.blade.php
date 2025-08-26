<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FishTrack - Sistema de Seguimiento de Pesca</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 50%, #f1f5f9 100%);
            color: #374151;
            font-family: 'Segoe UI', Roboto, sans-serif;
            min-height: 100vh;
            position: relative;
        }
        
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="waves" x="0" y="0" width="100" height="100" patternUnits="userSpaceOnUse"><path d="M0 50 Q25 40 50 50 T100 50" stroke="%230891b2" stroke-width="0.5" fill="none" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23waves)"/></svg>');
            pointer-events: none;
        }
        
        .hero-section {
            padding: 6rem 0;
            text-align: center;
            position: relative;
            z-index: 1;
        }
        
        .hero-title {
            font-size: 4rem;
            font-weight: 800;
            background: linear-gradient(135deg, #0891b2, #06b6d4, #0e7490);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1.5rem;
        }
        
        .hero-subtitle {
            font-size: 1.4rem;
            color: #6b7280;
            margin-bottom: 3rem;
            font-weight: 400;
        }
        
        .feature-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1.5rem;
            padding: 2.5rem;
            margin-bottom: 2rem;
            transition: all 0.4s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            position: relative;
            overflow: hidden;
        }
        
        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #0891b2, #06b6d4);
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(8, 145, 178, 0.15);
            border-color: #0891b2;
        }
        
        .feature-icon {
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            filter: drop-shadow(0 0 10px rgba(8, 145, 178, 0.3));
        }
        
        .feature-card h4 {
            color: #0891b2;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        .feature-card p {
            color: #6b7280;
            line-height: 1.6;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #0891b2, #06b6d4);
            border: none;
            padding: 1rem 2.5rem;
            border-radius: 1rem;
            font-weight: 700;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(8, 145, 178, 0.3);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(8, 145, 178, 0.4);
            background: linear-gradient(135deg, #06b6d4, #0891b2);
        }
        
        .btn-outline-light {
            border: 3px solid #0891b2;
            color: #0891b2;
            padding: 1rem 2.5rem;
            border-radius: 1rem;
            font-weight: 700;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            background: transparent;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .btn-outline-light:hover {
            background: #0891b2;
            color: #ffffff;
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(8, 145, 178, 0.4);
        }
        
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid #e2e8f0;
            padding: 1rem 0;
        }
        
        .navbar-brand {
            color: #0891b2 !important;
            font-weight: 800;
            font-size: 1.8rem;
        }
        
        .navbar-nav .btn {
            margin-left: 0.5rem;
        }
        
        .stats-section {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            padding: 4rem 0;
            margin: 3rem 0;
            border-top: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .stat-item {
            text-align: center;
            padding: 2rem;
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            color: #0891b2;
        }
        
        .stat-label {
            color: #6b7280;
            font-size: 1.1rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        footer {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border-top: 1px solid #e2e8f0;
            padding: 2rem 0;
            text-align: center;
        }
        
        footer p {
            color: #6b7280;
            margin: 0;
        }
        
        /* Animaciones */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        .hero-title {
            animation: float 3s ease-in-out infinite;
        }
        
        .feature-card {
            animation: float 4s ease-in-out infinite;
            animation-delay: calc(var(--i) * 0.2s);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-subtitle {
                font-size: 1.1rem;
            }
            
            .feature-card {
                padding: 2rem;
            }
        }
    </style>
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand" href="/">🐟 FishTrack</a>
            
            <div class="navbar-nav ms-auto">
                @if (Route::has('login'))
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">Dashboard Admin</a>
                        @else
                            <a href="{{ route('aprendiz.dashboard') }}" class="btn btn-primary">Dashboard Aprendiz</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-light">Cerrar Sesión</button>
                        </form>
                    @else
                        
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1 class="hero-title">FishTrack</h1>
            <p class="hero-subtitle">Sistema inteligente de seguimiento y gestión de pesca</p>
            
            @guest
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Iniciar Sesión</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg">Registrarse</a>
                    @endif
                </div>
            @endguest
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <div class="feature-card" style="--i: 1;">
                        <div class="feature-icon">🎣</div>
                        <h4>Captura de Datos</h4>
                        <p>Registra y gestiona información detallada de cada lote de pesca con precisión y eficiencia. Sistema de captura en tiempo real.</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="feature-card" style="--i: 2;">
                        <div class="feature-icon">📊</div>
                        <h4>Análisis en Tiempo Real</h4>
                        <p>Monitorea el rendimiento y obtén insights valiosos sobre tu operación pesquera con gráficos interactivos.</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="feature-card" style="--i: 3;">
                        <div class="feature-icon">📈</div>
                        <h4>Reportes Detallados</h4>
                        <p>Genera reportes completos para optimizar tus procesos y mejorar la productividad de tu operación.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">100%</div>
                        <div class="stat-label">Precisión</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">24/7</div>
                        <div class="stat-label">Monitoreo</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">+50%</div>
                        <div class="stat-label">Eficiencia</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">∞</div>
                        <div class="stat-label">Escalabilidad</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; {{ date('Y') }} FishTrack. Sistema de gestión pesquera inteligente.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
