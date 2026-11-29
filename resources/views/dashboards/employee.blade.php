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
    @include('partials.zoo-navbar')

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

        <section class="arcadia-card p-4 mb-4">
            <h2 class="h4 mb-1">Visuels des animaux</h2>
            <p class="text-muted">Chargez une photo JPG, PNG ou WebP (5 Mo maximum). Les images précédentes sont conservées.</p>
            <div class="row g-3">
                @forelse (($animals ?? collect()) as $animal)
                    <div class="col-12 col-sm-6 col-lg-4">
                        <article class="border rounded-3 p-3 h-100">
                            @if ($animal->image_available)
                                <div class="arcadia-image-frame arcadia-employee-image mb-3">
                                    <img src="{{ $animal->image_url }}" alt="{{ $animal->name }}" class="arcadia-image-cover" data-image-fallback>
                                    <div class="arcadia-image-placeholder" data-image-placeholder hidden aria-hidden="true">Visuel indisponible</div>
                                </div>
                            @else
                                <div class="arcadia-image-placeholder arcadia-employee-image rounded-3 mb-3" role="img" aria-label="Visuel de {{ $animal->name }} indisponible">{{ $animal->name }}</div>
                            @endif
                            <h3 class="h6">{{ $animal->name }} <span class="text-muted fw-normal">— {{ $animal->habitat->name ?? 'Habitat non renseigné' }}</span></h3>
                            <form method="POST" action="{{ route('employee.animals.image.update', $animal) }}" enctype="multipart/form-data">
                                @csrf
                                @method('PATCH')
                                <label for="employee_animal_image_{{ $animal->id }}" class="form-label small">Choisir une nouvelle image</label>
                                <input
                                    id="employee_animal_image_{{ $animal->id }}"
                                    name="image_file"
                                    type="file"
                                    class="form-control form-control-sm"
                                    accept="image/jpeg,image/png,image/webp"
                                    required
                                >
                                <button type="submit" class="btn btn-arcadia-primary btn-sm mt-2">Mettre à jour l’image</button>
                            </form>
                        </article>
                    </div>
                @empty
                    <div class="col-12"><p class="text-muted mb-0">Aucun animal disponible.</p></div>
                @endforelse
            </div>
        </section>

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
                            <label for="food_name" class="form-label fw-bold">Aliment proposé</label>
                            <input
                                type="text"
                                id="food_name"
                                name="food_name"
                                value="{{ old('food_name') }}"
                                class="form-control"
                                placeholder="Ex. : Viande rouge, Fruits frais, Granulés"
                                maxlength="150"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="quantity_grams" class="form-label fw-bold">Quantité (grammes)</label>
                            <input
                                type="number"
                                id="quantity_grams"
                                name="quantity_grams"
                                value="{{ old('quantity_grams') }}"
                                class="form-control"
                                min="1"
                                max="100000"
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
                                required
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
                                    <th>Employé</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse (($recentConsumptions ?? collect()) as $consumption)
                                    <tr>
                                        <td><strong>{{ $consumption->animal->name ?? 'Animal' }}</strong></td>
                                        <td>{{ $consumption->food_name }}</td>
                                        <td>{{ number_format($consumption->quantity_grams, 0, ',', ' ') }} g</td>
                                        <td>{{ $consumption->consumed_at?->format('d/m/Y H:i') }}</td>
                                        <td>{{ $consumption->employee->name ?? '—' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-muted">Aucune consommation enregistrée pour le moment.</td>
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
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse (($pendingReviews ?? collect()) as $review)
                            <tr>
                                <td><strong>{{ $review->pseudo }}</strong></td>
                                <td>{{ $review->comment }}</td>
                                <td>
                                    <div class="d-flex flex-wrap gap-2">
                                        <form method="POST" action="{{ route('employee.reviews.approve', $review) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-arcadia-primary btn-sm">Approuver</button>
                                        </form>
                                        <form method="POST" action="{{ route('employee.reviews.reject', $review) }}" data-confirm="Retirer définitivement cet avis ?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm">Rejeter</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-muted">Aucun avis en attente de modération.</td>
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