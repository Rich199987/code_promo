<!DOCTYPE html>
<html lang="{{ session('lang', 'fr') }}" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Code_Promo')</title>
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    
    @yield('extra_css')
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center" href="{{ route('index') }}">
                    <i class="fas fa-tags me-2"></i>
                    <span>Code_Promo</span>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('index') ? 'active' : '' }}" href="{{ route('index') }}">
                                <i class="fas fa-home me-1"></i> Accueil
                            </a>
                        </li>
                        
                        @auth
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                    <i class="fas fa-chart-line me-1"></i> Tableau de bord
                                </a>
                            </li>
                            
                            @if (auth()->user()->user_type == 'entrepreneur')
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('produits') ? 'active' : '' }}" href="{{ route('produits') }}">
                                        <i class="fas fa-box me-1"></i> Produits & Services
                                    </a>
                                </li>
                                                @endif
                            
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('') ? 'active' : '' }}" href="">
                                    <i class="fas fa-graduation-cap me-1"></i> Services de Mentorat
                                </a>
                            </li>
                            
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('') ? 'active' : '' }}" href="">
                                    <i class="fas fa-bullhorn me-1"></i> Services Marketing
                                </a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">
                                    <i class="fas fa-info-circle me-1"></i> À propos
                                </a>
                            </li>
                        @endauth
                        
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('formcode') ? 'active' : '' }}" href="{{ route('formcode') }}">
                                <i class="fas fa-ticket-alt me-1"></i> Obtenir un code
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('partenaires') ? 'active' : '' }}" href="{{ route('partenaires') }}">
                                <i class="fas fa-handshake me-1"></i> Partenaires
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('actualites') ? 'active' : '' }}" href="{{ route('actualites') }}">
                                <i class="fas fa-newspaper me-1"></i> Actualités
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('formcarte') ? 'active' : '' }}" href="{{ route('formcarte') }}">
                                <i class="fas fa-id-card me-1"></i> Carte fidélité
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('search') ? 'active' : '' }}" href="{{ route('search') }}">
                                <i class="fas fa-search me-1"></i> Recherche
                            </a>
                        </li>
                    </ul>
                    
                    <ul class="navbar-nav">
                        <!-- Language Selector -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="languageDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-globe me-1"></i> 
                                {{ session('lang') == 'en' ? 'English' : 'Français' }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="languageDropdown">
                                <li><a class="dropdown-item" href="{{ route('set_language', ['lang' => 'fr']) }}">Français</a></li>
                                <li><a class="dropdown-item" href="{{ route('set_language', ['lang' => 'en']) }}">English</a></li>
                            </ul>
                        </li>
                        
                        @auth
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-user me-1"></i> {{ auth()->user()->username }}
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                    <li><a class="dropdown-item" href="{{ route('profile') }}"><i class="fas fa-id-card me-2"></i> Mon profil</a></li>
                                    <li><a class="dropdown-item" href="{{ route('dashboard') }}"><i class="fas fa-tachometer-alt me-2"></i> Tableau de bord</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="{{ route('logout') }}"><i class="fas fa-sign-out-alt me-2"></i> Déconnexion</a></li>
                                </ul>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link btn btn-sm btn-outline-info ms-lg-2" href="{{ route('login') }}">
                                    <i class="fas fa-sign-in-alt me-1"></i> Connexion
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link btn btn-sm btn-info ms-lg-2" href="{{ route('register') }}">
                                    <i class="fas fa-user-plus me-1"></i> Inscription
                                </a>
                            </li>
                        @endauth
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    
    <main class="container py-4">
        <!-- Flash Messages -->
        @if (session('messages'))
                <div class="flash-messages">
                    @foreach (session('messages') as $category => $message)
                        <div class="alert alert-{{ $category }} alert-dismissible fade show" role="alert">
                            {{ $message }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endforeach
                </div>
            @endif
        
        <!-- Content -->
        @yield('content')
    </main>
    
    <footer class="bg-dark text-light py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5><i class="fas fa-tags me-2"></i> Code_Promo</h5>
                    <p class="text-muted small mb-4">Une plateforme innovante pour aider les entrepreneurs à booster leur visibilité, augmenter leurs ventes et améliorer leur réseau professionnel.</p>
                </div>
                <div class="col-md-2">
                    <h6>Liens utiles</h6>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('index') }}" class="text-decoration-none link-light">Accueil</a></li>
                        <li><a href="{{ route('about') }}" class="text-decoration-none link-light">À propos</a></li>
                        <li><a href="{{ route('partenaires') }}" class="text-decoration-none link-light">Partenaires</a></li>
                        <li><a href="{{ route('actualites') }}" class="text-decoration-none link-light">Actualités</a></li>
                        <li><a href="{{ route('formcarte') }}" class="text-decoration-none link-light">Carte fidélité</a></li>
                        <li><a href="{{ route('search') }}" class="text-decoration-none link-light">Recherche</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6>Nos services</h6>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('formcode') }}" class="text-decoration-none link-light">Codes promotionnels</a></li>
                        <li><a href="" class="text-decoration-none link-light">Mentorat</a></li>
                        <li><a href="" class="text-decoration-none link-light">Marketing d'influence</a></li>
                        <li><a href="{{ route('formcarte') }}" class="text-decoration-none link-light">Carte fidélité</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6>Nous contacter</h6>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-envelope me-2"></i> contact@code-promo.com</li>
                        <li><i class="fas fa-phone me-2"></i> +33 1 23 45 67 89</li>
                        <li class="mt-3">
                            <a href="#" class="text-decoration-none link-light me-2"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="text-decoration-none link-light me-2"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="text-decoration-none link-light me-2"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="text-decoration-none link-light"><i class="fab fa-linkedin-in"></i></a>
                        </li>
                    </ul>
                </div>
            </div>
            <hr class="my-3">
            <div class="text-center text-muted small">
                &copy; {{ now()->year }} Code_Promo. Tous droits réservés.
            </div>
        </div>
    </footer>
    
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Custom JS -->
    <script>
        // Activate tooltips everywhere
        document.addEventListener('DOMContentLoaded', function () {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            });
        });
    </script>
    
    @yield('extra_js')
</body>
</html>
