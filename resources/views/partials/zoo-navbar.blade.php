<header>
    <nav class="navbar navbar-expand-lg navbar-dark arcadia-navbar">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}" aria-label="Zoo Arcadia, accueil">
                <img src="{{ asset('images/logo-arcadia-ivoire.png') }}" alt="Zoo Arcadia" class="arcadia-logo-img">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Basculer la navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Accueil</a>
                    </li>
                    @if (request()->routeIs('home'))
                        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#habitats">Habitats</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#services">Services</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#avis">Avis</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#contact">Contact</a></li>
                    @endif
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('hours') ? 'active' : '' }}" href="{{ route('hours') }}">Horaires</a>
                    </li>
                    @guest
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Connexion</a>
                        </li>
                    @else
                        <li class="nav-item dropdown">
                            <button class="nav-link dropdown-toggle border-0 bg-transparent" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                {{ auth()->user()->name }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end p-2">
                                @if (auth()->user()->hasRole('admin'))
                                    <li><a class="dropdown-item rounded-2" href="{{ route('admin.dashboard') }}">Tableau de bord admin</a></li>
                                @elseif (auth()->user()->hasRole('employee'))
                                    <li><a class="dropdown-item rounded-2" href="{{ route('employee.dashboard') }}">Espace employé</a></li>
                                @elseif (auth()->user()->hasRole('veterinarian'))
                                    <li><a class="dropdown-item rounded-2" href="{{ route('vet.dashboard') }}">Espace vétérinaire</a></li>
                                @else
                                    <li><span class="dropdown-item-text text-muted">Aucun espace associé à ce compte.</span></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="btn btn-arcadia-primary btn-sm w-100">Déconnexion</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>
</header>
