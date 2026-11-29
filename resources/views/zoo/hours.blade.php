<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zoo Arcadia — Horaires et accès</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/arcadia.css') }}">
</head>
<body>
    @include('partials.zoo-navbar')

    <main class="container arcadia-section">
        <header class="mb-4">
            <p class="small text-uppercase fw-bold text-muted mb-1">Préparez votre visite</p>
            <h1 class="h2 mb-2">Horaires, billetterie et accès</h1>
            <p class="text-muted mb-0">Retrouvez les informations essentielles avant de venir au Zoo Arcadia.</p>
        </header>

        <section class="row g-4 mb-5" aria-label="Horaires d’ouverture">
            <div class="col-12 col-lg-7">
                <article class="arcadia-card arcadia-hours-card p-4 p-md-5 h-100">
                    <h2 class="h4 mb-3">Horaires d’ouverture</h2>
                    <p class="text-muted">Le parc vous accueille {{ $hours->opening_days }}.</p>
                    <div class="d-flex flex-column flex-sm-row justify-content-between gap-2 py-3 border-bottom">
                        <span class="fw-bold">Ouverture du zoo</span>
                        <span class="arcadia-hours-time">{{ $hours->opens_at }} – {{ $hours->closes_at }}</span>
                    </div>
                    <div class="d-flex flex-column flex-sm-row justify-content-between gap-2 py-3">
                        <span class="fw-bold">Dernière admission</span>
                        <span class="arcadia-hours-time">{{ $hours->last_admission_at }}</span>
                    </div>
                    <p class="small text-muted mb-0">Les horaires peuvent évoluer lors de jours particuliers. Vérifiez les informations avant votre déplacement.</p>
                </article>
            </div>
            <div class="col-12 col-lg-5">
                <article class="arcadia-sage-band p-4 p-md-5 h-100">
                    <h2 class="h4 mb-3">Billetterie et accès</h2>
                    <p><strong>Billetterie :</strong> les billets sont disponibles à l’accueil du zoo.</p>
                    <p><strong>Tarifs et conditions :</strong> contactez l’équipe du zoo pour les informations à jour.</p>
                    <p class="mb-0"><strong>Dernière entrée :</strong> présentez-vous avant {{ $hours->last_admission_at }} pour profiter de votre visite.</p>
                </article>
            </div>
        </section>

        <section class="arcadia-card p-4 p-md-5 mb-4">
            <h2 class="h4 mb-3">Quelques repères pour votre visite</h2>
            <div class="row g-4">
                <div class="col-12 col-md-4">
                    <h3 class="h6">Respect des animaux</h3>
                    <p class="text-muted mb-0">Suivez les consignes affichées et ne nourrissez pas les animaux.</p>
                </div>
                <div class="col-12 col-md-4">
                    <h3 class="h6">Prévoir son arrivée</h3>
                    <p class="text-muted mb-0">La dernière admission est à {{ $hours->last_admission_at }} ; prévoyez suffisamment de temps pour découvrir le parc.</p>
                </div>
                <div class="col-12 col-md-4">
                    <h3 class="h6">Informations pratiques</h3>
                    <p class="text-muted mb-0">Pour les tarifs, l’accès et les conditions particulières, demandez confirmation à l’accueil.</p>
                </div>
            </div>
        </section>

        <div class="text-center">
            <a href="{{ route('home') }}#contact" class="btn btn-arcadia-primary">Contacter l’équipe du zoo</a>
        </div>
    </main>

    @include('partials.zoo-footer')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @vite('resources/js/app.js')
</body>
</html>
