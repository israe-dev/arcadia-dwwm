<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zoo Arcadia — Espace Vétérinaire</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/arcadia.css') }}">
</head>
<body>
    @include('partials.zoo-navbar')

    <main class="container arcadia-section">
        <div class="mb-4">
            <h1 class="h2 mb-1">Tableau de bord Vétérinaire</h1>
            <p class="text-muted mb-0">Suivi sanitaire des animaux, rapports vétérinaires et commentaires d'habitats.</p>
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
                    <h2 class="h4 mb-3">Nouveau rapport vétérinaire</h2>
                    <form method="POST" action="{{ route('vet.reports.store') }}">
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
                            <label for="animal_state" class="form-label fw-bold">État de santé</label>
                            <input
                                type="text"
                                id="animal_state"
                                name="animal_state"
                                value="{{ old('animal_state') }}"
                                class="form-control"
                                placeholder="Ex. : Bon état, Surveillance légère"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="visit_date" class="form-label fw-bold">Date de visite</label>
                            <input
                                type="date"
                                id="visit_date"
                                name="visit_date"
                                value="{{ old('visit_date', date('Y-m-d')) }}"
                                class="form-control"
                                required
                            >
                        </div>

                        <div class="row g-3">
                            <div class="col-md-8 mb-3">
                                <label for="proposed_food" class="form-label fw-bold">Alimentation proposée</label>
                                <input
                                    type="text"
                                    id="proposed_food"
                                    name="proposed_food"
                                    value="{{ old('proposed_food') }}"
                                    class="form-control"
                                    maxlength="150"
                                >
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="food_grams" class="form-label fw-bold">Quantité (g)</label>
                                <input
                                    type="number"
                                    id="food_grams"
                                    name="food_grams"
                                    value="{{ old('food_grams') }}"
                                    class="form-control"
                                    min="0"
                                    max="100000"
                                >
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="details" class="form-label fw-bold">Observations / Détails</label>
                            <textarea
                                id="details"
                                name="details"
                                rows="3"
                                class="form-control"
                                placeholder="Compte rendu clinique, alimentation, recommandations..."
                            >{{ old('details') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-arcadia-primary">
                            Enregistrer le rapport
                        </button>
                    </form>
                </section>
            </div>

            <div class="col-lg-6">
                <section class="arcadia-card p-4 h-100">
                    <h2 class="h4 mb-3">Commentaire vétérinaire par habitat</h2>
                    @foreach (($habitats ?? collect()) as $habitat)
                        <form method="POST" action="{{ route('vet.habitats.comment', $habitat) }}" class="border-bottom pb-3 mb-3">
                            @csrf
                            @method('PATCH')

                            <label for="habitat_comment_{{ $habitat->id }}" class="form-label fw-bold">
                                {{ $habitat->name }}
                            </label>
                            <div class="input-group">
                                <input
                                    type="text"
                                    id="habitat_comment_{{ $habitat->id }}"
                                        name="vet_comment"
                                        value="{{ old('vet_comment', $habitat->vet_comment) }}"
                                    class="form-control"
                                    placeholder="Avis vétérinaire sur l'habitat"
                                        maxlength="1500"
                                        required
                                >
                                <button type="submit" class="btn btn-arcadia-accent">
                                    Mettre à jour
                                </button>
                            </div>
                        </form>
                    @endforeach
                </section>
            </div>
        </div>

        <section class="arcadia-card p-4">
            <h2 class="h4 mb-3">Animaux et derniers rapports</h2>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Animal</th>
                            <th>Habitat</th>
                            <th>État actuel</th>
                            <th>Dernier rapport</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse (($animals ?? collect()) as $animal)
                            @php
                                $latestReport = $animal->veterinaryReports->first() ?? null;
                            @endphp
                            <tr>
                                <td><strong>{{ $animal->name }}</strong></td>
                                <td>{{ $animal->habitat->name ?? '—' }}</td>
                                <td><span class="badge arcadia-badge-health px-3 py-2">{{ $animal->health_state ?: 'Non renseigné' }}</span></td>
                                <td>
                                    @if ($latestReport)
                                        <div><strong>{{ $latestReport->visit_date?->format('d/m/Y') }}</strong> · {{ $latestReport->animal_state }}</div>
                                        @if ($latestReport->proposed_food || $latestReport->food_grams !== null)
                                            <div class="small text-muted">
                                                Alimentation : {{ $latestReport->proposed_food ?? 'Non précisée' }}
                                                @if ($latestReport->food_grams !== null) ({{ $latestReport->food_grams }} g) @endif
                                            </div>
                                        @endif
                                        @if ($latestReport->details)
                                            <p class="small mb-0 mt-1">{{ $latestReport->details }}</p>
                                        @endif
                                    @else
                                        <span class="text-muted">Aucun rapport</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-muted">Aucun animal trouvé.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    @include('partials.zoo-footer')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @vite('resources/js/app.js')
</body>
</html>