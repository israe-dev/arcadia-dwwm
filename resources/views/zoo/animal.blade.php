<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zoo Arcadia — {{ $animal->name ?? $animal->prenom ?? 'Fiche animal' }}</title>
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
                    <ul class="navbar-nav ms-auto gap-2">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('home') }}">Accueil</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Connexion</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="container arcadia-section">
        <div class="mb-4">
            <a href="{{ route('home') }}" class="btn btn-arcadia-accent btn-sm">
                &larr; Retour à l'accueil
            </a>
        </div>

        @if(isset($animal))
            @php
                $animalName = $animal->name ?? $animal->prenom ?? 'Animal';
                $animalSpecies = $animal->species ?? $animal->race ?? null;
                $animalHealth = $animal->health_status ?? $animal->etat ?? null;
                $animalDescription = $animal->description ?? null;
                $habitatName = $animal->habitat->name ?? $animal->habitat->nom ?? null;
                $habitatComment = $animal->habitat->veterinary_comment ?? $animal->habitat->avis_veterinaire ?? null;
                $reports = $animal->veterinaryReports ?? $veterinaryReports ?? collect();
            @endphp

            <section class="arcadia-card p-4 p-md-5 mb-4">
                <div class="row g-4 align-items-center">
                    <div class="col-md-5">
                        @if(!empty($animal->image_url ?? $animal->photo ?? null))
                            <img
                                src="{{ asset($animal->image_url ?? $animal->photo) }}"
                                alt="{{ $animalName }}"
                                class="img-fluid rounded-3 w-100"
                                style="max-height: 320px; object-fit: cover;"
                            >
                        @else
                            <div class="arcadia-sage-band p-5 text-center">
                                <p class="mb-1 fw-bold" style="color: var(--arcadia-forest);">{{ $animalName }}</p>
                                <small class="text-muted">Fiche d'observation — Zoo Arcadia</small>
                            </div>
                        @endif
                    </div>

                    <div class="col-md-7">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                            <h1 class="h2 mb-0">{{ $animalName }}</h1>
                            @if($animalHealth)
                                <span class="badge arcadia-badge-health px-3 py-2">{{ $animalHealth }}</span>
                            @endif
                        </div>

                        @if($animalSpecies)
                            <p class="mb-2"><strong>Espèce :</strong> {{ $animalSpecies }}</p>
                        @endif

                        @if($habitatName)
                            <p class="mb-3"><strong>Habitat :</strong> {{ $habitatName }}</p>
                        @endif

                        @if($animalDescription)
                            <p class="mb-3">{{ $animalDescription }}</p>
                        @endif

                        @if($habitatComment)
                            <div class="arcadia-sage-band p-3 mb-3">
                                <strong>Avis vétérinaire de l'habitat :</strong>
                                <p class="mb-0 mt-1">{{ $habitatComment }}</p>
                            </div>
                        @endif

                        @if(isset($viewsCount))
                            <p class="small text-muted mb-0">
                                Consultations enregistrées (NoSQL) : <strong>{{ $viewsCount }}</strong>
                            </p>
                        @endif
                    </div>
                </div>
            </section>

            @if(is_countable($reports) && count($reports) > 0)
                <section class="arcadia-card p-4">
                    <h2 class="h4 mb-3">Suivi vétérinaire</h2>
                    <div class="list-group list-group-flush">
                        @foreach($reports as $report)
                            <div class="list-group-item px-0 bg-transparent">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <strong>{{ $report->health_status ?? $report->etat ?? 'Observation' }}</strong>
                                    @if(!empty($report->created_at))
                                        <small class="text-muted">{{ \Carbon\Carbon::parse($report->created_at)->format('d/m/Y') }}</small>
                                    @endif
                                </div>
                                <p class="mb-1">{{ $report->details ?? $report->notes ?? $report->comment ?? '' }}</p>
                                @if(!empty($report->food_given ?? $report->nourriture ?? null) || !empty($report->food_quantity ?? $report->quantite ?? null))
                                    <small class="text-muted">
                                        Alimentation : {{ $report->food_given ?? $report->nourriture ?? '' }}
                                        @if(!empty($report->food_quantity ?? $report->quantite ?? null))
                                            ({{ $report->food_quantity ?? $report->quantite }})
                                        @endif
                                    </small>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
        @else
            <div class="arcadia-card p-4">
                <p class="mb-0">Aucune information disponible pour cet animal.</p>
            </div>
        @endif
    </main>

    <footer class="arcadia-footer py-4 mt-5">
        <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
            <span class="small">&copy; {{ date('Y') }} Zoo Arcadia — Découverte &amp; biodiversité</span>
            <a href="{{ route('home') }}" class="text-decoration-none small" style="color: var(--arcadia-ochre);">
                Retour à l'accueil
            </a>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>