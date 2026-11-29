<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zoo Arcadia — {{ $animal->name }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/arcadia.css') }}">
</head>
<body>
    @include('partials.zoo-navbar')

    <main class="container arcadia-section">
        <a href="{{ route('home') }}" class="btn btn-arcadia-accent btn-sm mb-4">&larr; Retour à la découverte du zoo</a>

        <section class="arcadia-card p-4 p-md-5 mb-4">
            <div class="row g-4 align-items-center">
                <div class="col-md-5">
                    @if ($animal->image_available)
                        <div class="arcadia-image-frame arcadia-detail-image rounded-3">
                            <img src="{{ $animal->image_url }}" alt="{{ $animal->name }}" class="arcadia-image-cover" data-image-fallback>
                            <div class="arcadia-image-placeholder" data-image-placeholder hidden aria-hidden="true">Visuel indisponible</div>
                        </div>
                    @else
                        <div class="arcadia-image-placeholder arcadia-detail-image rounded-3 p-5 text-center" role="img" aria-label="Visuel de {{ $animal->name }} indisponible">
                            <img src="{{ asset('images/logo-arcadia-vert.png') }}" alt="" class="img-fluid arcadia-logo-auth mb-3">
                            <p class="mb-0 fw-bold text-dark">{{ $animal->name }}</p>
                        </div>
                    @endif
                </div>
                <div class="col-md-7">
                    <p class="text-uppercase small fw-bold text-muted mb-1">Rencontre avec</p>
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                        <h1 class="display-6 mb-0">{{ $animal->name }}</h1>
                        <span class="badge arcadia-badge-health px-3 py-2">{{ $animal->health_state ?: 'État non renseigné' }}</span>
                    </div>
                    <p class="fs-5"><strong>Espèce :</strong> {{ $animal->breed }}</p>
                    <p><strong>Habitat :</strong> {{ $animal->habitat->name }}</p>
                    @if ($animal->habitat->description)
                        <p class="text-muted">{{ $animal->habitat->description }}</p>
                    @endif
                    @if ($animal->habitat->vet_comment)
                        <div class="arcadia-sage-band p-3 mb-3">
                            <strong>Le regard de l’équipe vétérinaire sur l’habitat</strong>
                            <p class="mb-0 mt-1">{{ $animal->habitat->vet_comment }}</p>
                        </div>
                    @endif
                    <p class="small text-muted mb-0">Consultations de cette fiche : <strong>{{ $viewsCount }}</strong></p>
                </div>
            </div>
        </section>

        <section class="arcadia-card p-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-3">
                <div>
                    <h2 class="h3 mb-1">Suivi vétérinaire</h2>
                    <p class="text-muted mb-0">Historique des visites et recommandations de soin.</p>
                </div>
                @if ($animal->veterinaryReports->isNotEmpty())
                    <div>
                        <label for="reportSearch" class="form-label fw-bold">Filtrer les rapports</label>
                        <input id="reportSearch" type="search" class="form-control" placeholder="État, date, alimentation…" data-report-search>
                    </div>
                @endif
            </div>
            <div class="list-group list-group-flush">
                @forelse ($animal->veterinaryReports as $report)
                    <article class="list-group-item px-0 py-3" data-report-item data-search="{{ $report->visit_date?->format('d/m/Y') }} {{ $report->animal_state }} {{ $report->proposed_food }} {{ $report->details }}">
                        <div class="d-flex flex-column flex-sm-row justify-content-between gap-2 mb-2">
                            <h3 class="h5 mb-0">{{ $report->animal_state }}</h3>
                            <time class="text-muted">{{ $report->visit_date?->format('d/m/Y') }}</time>
                        </div>
                        @if ($report->details)
                            <p class="mb-2">{{ $report->details }}</p>
                        @endif
                        @if ($report->proposed_food || $report->food_grams !== null)
                            <p class="small text-muted mb-0">
                                Alimentation proposée : {{ $report->proposed_food ?: 'Non précisée' }}
                                @if ($report->food_grams !== null) — {{ number_format($report->food_grams, 0, ',', ' ') }} g @endif
                            </p>
                        @endif
                    </article>
                @empty
                    <p class="text-muted mb-0">Aucun rapport vétérinaire n’est encore disponible pour cet animal.</p>
                @endforelse
            </div>
        </section>
    </main>

    @include('partials.zoo-footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @vite('resources/js/app.js')
</body>
</html>
