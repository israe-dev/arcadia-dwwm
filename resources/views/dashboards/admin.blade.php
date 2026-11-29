<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zoo Arcadia — Administration</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/arcadia.css') }}">
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark arcadia-navbar">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                    <img
                        src="{{ asset('images/logo-arcadia-ivoire.png') }}"
                        alt="Zoo Arcadia"
                        class="arcadia-logo-img"
                    >
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Basculer la navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="mainNav">
                    <ul class="navbar-nav ms-auto align-items-lg-center gap-2">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('home') }}">Accueil public</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="{{ route('admin.dashboard') }}">Administration</a>
                        </li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-arcadia-accent btn-sm">
                                    Déconnexion
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="container arcadia-section">
        <div class="mb-4">
            <h1 class="h2 mb-1">Tableau de bord Administrateur</h1>
            <p class="text-muted mb-0">Vue d'ensemble des habitats, animaux, services et fréquentation.</p>
        </div>

        @if (session('status'))
            <div class="alert alert-success" role="alert">
                {{ session('status') }}
            </div>
        @endif

        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="arcadia-card p-4 h-100">
                    <div class="text-muted small text-uppercase fw-bold mb-1">Habitats</div>
                    <div class="h2 mb-0">{{ isset($habitats) ? $habitats->count() : 0 }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="arcadia-card p-4 h-100">
                    <div class="text-muted small text-uppercase fw-bold mb-1">Animaux</div>
                    <div class="h2 mb-0">{{ isset($animals) ? $animals->count() : 0 }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="arcadia-card p-4 h-100">
                    <div class="text-muted small text-uppercase fw-bold mb-1">Services</div>
                    <div class="h2 mb-0">{{ isset($services) ? $services->count() : 0 }}</div>
                </div>
            </div>
        </div>

        <section class="arcadia-card p-4">
            <h2 class="h4 mb-3">Synthèse des habitats et animaux</h2>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Habitat</th>
                            <th>Animaux</th>
                            <th>Avis vétérinaire</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse (($habitats ?? collect()) as $habitat)
                            <tr>
                                <td><strong>{{ $habitat->name }}</strong></td>
                                <td>
                                    @if ($habitat->relationLoaded('animals') && $habitat->animals->isNotEmpty())
                                        {{ $habitat->animals->pluck('name')->join(', ') }}
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>{{ $habitat->veterinary_comment ?? $habitat->avis_veterinaire ?? 'Aucun commentaire' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-muted">Aucun habitat trouvé.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>