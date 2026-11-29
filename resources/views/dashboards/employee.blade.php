<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zoo Arcadia — Espace Employé</title>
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
                            <a class="nav-link active" href="{{ route('employee.dashboard') }}">Espace Employé</a>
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
            <h1 class="h2 mb-1">Tableau de bord Employé</h1>
            <p class="text-muted mb-0">Enregistrement des rations alimentaires et suivi quotidien des animaux.</p>
        </div>

        @if (session('status'))
            <div class="alert alert-success" role="alert">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row g-4 mb-4">
            <div class="col-lg-6">
                <section class="arcadia-card p-4 h-100">
                    <h2 class="h4 mb-3">Enregistrer une consommation alimentaire</h2>
                    <form method="POST" action="{{ route('employee.consumptions.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="animal_id" class="form-label fw-bold">Animal</label>
                            <select id="animal_id" name="animal_id" class="form-select" required>
                                <option value="">Choisir un animal</option>
                                @foreach (($animals ?? collect()) as $animal)
                                    <option value="{{ $animal->id }}" @selected(old('animal_id') == $animal->id)>
                                        {{ $animal->name }} ({{ $animal->habitat->name ?? 'Habitat' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="food" class="form-label fw-bold">Aliment proposé</label>
                            <input
                                type="text"
                                id="food"
                                name="food"
                                value="{{ old('food') }}"
                                class="form-control"
                                placeholder="Ex. : Viande rouge, Fruits frais, Granulés"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="quantity" class="form-label fw-bold">Quantité</label>
                            <input
                                type="text"
                                id="quantity"
                                name="quantity"
                                value="{{ old('quantity') }}"
                                class="form-control"
                                placeholder="Ex. : 4.5 kg, 2 seaux"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="consumed_at" class="form-label fw-bold">Date et heure</label>
                            <input
                                type="datetime-local"
                                id="consumed_at"
                                name="consumed_at"
                                value="{{ old('consumed_at', now()->format('Y-m-d\TH:i')) }}"
                                class="form-control"
                            >
                        </div>

                        <button type="submit" class="btn btn-arcadia-primary">
                            Enregistrer la consommation
                        </button>
                    </form>
                </section>
            </div>

            <div class="col-lg-6">
                <section class="arcadia-card p-4 h-100">
                    <h2 class="h4 mb-3">Dernières consommations enregistrées</h2>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Animal</th>
                                    <th>Aliment</th>
                                    <th>Quantité</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse (($consumptions ?? collect()) as $consumption)
                                    <tr>
                                        <td><strong>{{ $consumption->animal->name ?? 'Animal' }}</strong></td>
                                        <td>{{ $consumption->food ?? $consumption->food_type ?? '—' }}</td>
                                        <td>{{ $consumption->quantity ?? '—' }}</td>
                                        <td>{{ $consumption->consumed_at ?? $consumption->created_at ?? '—' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-muted">Aucune consommation enregistrée pour le moment.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
        </div>

        <section class="arcadia-card p-4">
            <h2 class="h4 mb-3">Avis visiteurs en attente</h2>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Auteur</th>
                            <th>Commentaire</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse (($reviews ?? collect()) as $review)
                            <tr>
                                <td><strong>{{ $review->author_name ?? $review->pseudo ?? 'Visiteur' }}</strong></td>
                                <td>{{ $review->comment ?? $review->message ?? '' }}</td>
                                <td>
                                    <span class="badge arcadia-badge-health px-3 py-2">
                                        {{ $review->status ?? ($review->is_approved ? 'Validé' : 'En attente') }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-muted">Aucun avis visiteur à afficher.</td>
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