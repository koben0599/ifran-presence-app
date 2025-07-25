<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>IFran Presence - Système de Gestion des Présences</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
            <style>
            .hero-section {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                padding: 100px 0;
            }
            .feature-card {
                border: none;
                border-radius: 15px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.1);
                transition: transform 0.3s ease;
            }
            .feature-card:hover {
                transform: translateY(-5px);
            }
            .feature-icon {
                font-size: 3rem;
                color: #667eea;
                margin-bottom: 1rem;
            }
            .btn-custom {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                border: none;
                border-radius: 25px;
                padding: 12px 30px;
                color: white;
                font-weight: 600;
                transition: all 0.3s ease;
            }
            .btn-custom:hover {
                transform: translateY(-2px);
                box-shadow: 0 10px 20px rgba(0,0,0,0.2);
                color: white;
            }
            </style>
    </head>
    <body>
        <!-- Navigation -->
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container">
                <a class="navbar-brand fw-bold" href="#">
                    <i class="fas fa-graduation-cap me-2"></i>
                    IFran Presence
                </a>
                <div class="navbar-nav ms-auto">
                    @auth
                        <a class="nav-link" href="{{ url('/home') }}">
                            <i class="fas fa-tachometer-alt me-1"></i>
                            Dashboard
                        </a>
                    @else
                        <a class="nav-link" href="{{ route('login') }}">
                            <i class="fas fa-sign-in-alt me-1"></i>
                            Connexion
                        </a>
                        @if (Route::has('register'))
                            <a class="nav-link" href="{{ route('register') }}">
                                <i class="fas fa-user-plus me-1"></i>
                                Inscription
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
                </nav>

        <!-- Hero Section -->
        <section class="hero-section">
            <div class="container text-center">
                <h1 class="display-4 fw-bold mb-4">
                    <i class="fas fa-graduation-cap me-3"></i>
                    IFran Presence
                </h1>
                <p class="lead mb-5">
                    Système intelligent de gestion des présences et d'emploi du temps pour les établissements d'enseignement
                </p>
                @auth
                    <a href="{{ url('/home') }}" class="btn btn-custom btn-lg">
                        <i class="fas fa-arrow-right me-2"></i>
                        Accéder au Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-custom btn-lg me-3">
                        <i class="fas fa-sign-in-alt me-2"></i>
                        Se Connecter
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-user-plus me-2"></i>
                            S'inscrire
                        </a>
                    @endif
                @endauth
            </div>
        </section>

        <!-- Features Section -->
        <section class="py-5">
            <div class="container">
                <div class="row text-center mb-5">
                    <div class="col-12">
                        <h2 class="fw-bold mb-3">Fonctionnalités Principales</h2>
                        <p class="text-muted">Découvrez les outils puissants de notre plateforme</p>
                    </div>
                </div>
                
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="card feature-card h-100 text-center p-4">
                            <div class="card-body">
                                <i class="fas fa-calendar-check feature-icon"></i>
                                <h5 class="card-title fw-bold">Gestion des Présences</h5>
                                <p class="card-text">
                                    Suivi en temps réel des présences, retards et absences avec système de justifications intégré.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card feature-card h-100 text-center p-4">
                            <div class="card-body">
                                <i class="fas fa-clock feature-icon"></i>
                                <h5 class="card-title fw-bold">Emploi du Temps</h5>
                                <p class="card-text">
                                    Planning dynamique avec génération automatique de séances et gestion des salles.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card feature-card h-100 text-center p-4">
                            <div class="card-body">
                                <i class="fas fa-chart-bar feature-icon"></i>
                                <h5 class="card-title fw-bold">Statistiques Avancées</h5>
                                <p class="card-text">
                                    Tableaux de bord détaillés et rapports personnalisés pour un suivi optimal.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card feature-card h-100 text-center p-4">
                            <div class="card-body">
                                <i class="fas fa-bell feature-icon"></i>
                                <h5 class="card-title fw-bold">Notifications</h5>
                                <p class="card-text">
                                    Système d'alertes intelligent pour les absences et événements importants.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card feature-card h-100 text-center p-4">
                            <div class="card-body">
                                <i class="fas fa-users feature-icon"></i>
                                <h5 class="card-title fw-bold">Gestion Multi-Rôles</h5>
                                <p class="card-text">
                                    Interface adaptée pour administrateurs, enseignants, coordinateurs et étudiants.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card feature-card h-100 text-center p-4">
                            <div class="card-body">
                                <i class="fas fa-file-export feature-icon"></i>
                                <h5 class="card-title fw-bold">Export & Rapports</h5>
                                <p class="card-text">
                                    Génération de rapports PDF et exports Excel pour une analyse approfondie.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-dark text-white py-4">
            <div class="container text-center">
                <p class="mb-0">
                    <i class="fas fa-graduation-cap me-2"></i>
                    IFran Presence - Système de Gestion des Présences © {{ date('Y') }}
                </p>
        </div>
        </footer>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
