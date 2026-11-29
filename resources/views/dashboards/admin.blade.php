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
    @include('partials.zoo-navbar')

    <main class="container arcadia-section">
        <div class="mb-4">
            <p class="text-uppercase small fw-bold text-muted mb-1">Pilotage du zoo</p>
            <h1 class="h2 mb-1">Tableau de bord administrateur</h1>
            <p class="text-muted mb-0">Activité, fréquentation et gestion des animaux et habitats.</p>
        </div>

        @if (session('status'))
            <div class="alert alert-success" role="status">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <p class="fw-bold mb-1">L’action n’a pas pu être effectuée :</p>
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="row g-3 mb-5" aria-label="Indicateurs clés">
            @foreach ([
                ['Habitats', $stats['habitats_count']],
                ['Animaux', $stats['animals_count']],
                ['Rapports vétérinaires', $stats['reports_count']],
                ['Consommations', $stats['consumptions_count']],
                ['Avis en attente', $stats['pending_reviews_count']],
                ['Messages reçus', $stats['messages_count']],
                ['Services', $stats['services_count']],
            ] as [$label, $value])
                <div class="col-6 col-md-4 col-xl">
                    <article class="arcadia-card p-3 h-100">
                        <p class="small text-muted fw-bold text-uppercase mb-1">{{ $label }}</p>
                        <p class="h2 mb-0">{{ $value }}</p>
                    </article>
                </div>
            @endforeach
        </section>

        <section class="mb-5">
            <h2 class="h3 mb-1">Visuels du carrousel d’accueil</h2>
            <p class="text-muted mb-3">Ajoutez des images JPG, PNG ou WebP (5 Mo maximum), définissez leur ordre et choisissez celles publiées sur l’accueil.</p>
            <div class="arcadia-card p-4 mb-4">
                <h3 class="h5 mb-3">Ajouter une diapositive</h3>
                <form method="POST" action="{{ route('admin.slides.store') }}" enctype="multipart/form-data" class="row g-3">
                    @csrf
                    <div class="col-md-6">
                        <label for="new_slide_title" class="form-label">Titre</label>
                        <input id="new_slide_title" name="title" class="form-control" value="{{ old('title') }}" maxlength="120" required>
                    </div>
                    <div class="col-md-6">
                        <label for="new_slide_alt" class="form-label">Texte alternatif de l’image</label>
                        <input id="new_slide_alt" name="alt_text" class="form-control" value="{{ old('alt_text') }}" maxlength="255" required>
                    </div>
                    <div class="col-12">
                        <label for="new_slide_caption" class="form-label">Description</label>
                        <textarea id="new_slide_caption" name="caption" rows="2" class="form-control" maxlength="500">{{ old('caption') }}</textarea>
                    </div>
                    <div class="col-md-8">
                        <label for="new_slide_image" class="form-label">Image</label>
                        <input id="new_slide_image" name="image_file" type="file" class="form-control" accept="image/jpeg,image/png,image/webp" required>
                    </div>
                    <div class="col-md-2">
                        <label for="new_slide_order" class="form-label">Ordre</label>
                        <input id="new_slide_order" name="sort_order" type="number" class="form-control" value="{{ old('sort_order', 0) }}" min="0" max="10000">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <div class="form-check mb-2">
                            <input id="new_slide_active" name="is_active" type="checkbox" class="form-check-input" value="1" @checked(old('is_active', true))>
                            <label for="new_slide_active" class="form-check-label">Publié</label>
                        </div>
                    </div>
                    <div class="col-12"><button type="submit" class="btn btn-arcadia-primary">Ajouter au carrousel</button></div>
                </form>
            </div>

            <div class="row g-3">
                @forelse ($homepageSlides as $slide)
                    <div class="col-12 col-lg-6">
                        <article class="arcadia-card p-4 h-100">
                            @if ($slide->image_available)
                                <div class="arcadia-image-frame arcadia-admin-slide-image rounded-3 mb-3">
                                    <img src="{{ $slide->image_url }}" alt="{{ $slide->alt_text }}" class="arcadia-image-cover" data-image-fallback>
                                    <div class="arcadia-image-placeholder" data-image-placeholder hidden aria-hidden="true">Visuel indisponible</div>
                                </div>
                            @else
                                <div class="arcadia-image-placeholder arcadia-admin-slide-image rounded-3 mb-3" role="img" aria-label="Image de la diapositive indisponible">Image absente</div>
                            @endif
                            <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                                <div>
                                    <h3 class="h5 mb-1">{{ $slide->title }}</h3>
                                    <span class="badge {{ $slide->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                        {{ $slide->is_active ? 'Publié' : 'Masqué' }}
                                    </span>
                                </div>
                                <form method="POST" action="{{ route('admin.slides.destroy', $slide) }}" data-confirm="Retirer cette diapositive du carrousel ?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Retirer</button>
                                </form>
                            </div>
                            <form method="POST" action="{{ route('admin.slides.update', $slide) }}" enctype="multipart/form-data" class="row g-3">
                                @csrf
                                @method('PATCH')
                                <div class="col-md-6">
                                    <label for="slide_title_{{ $slide->id }}" class="form-label">Titre</label>
                                    <input id="slide_title_{{ $slide->id }}" name="title" class="form-control" value="{{ $slide->title }}" maxlength="120" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="slide_alt_{{ $slide->id }}" class="form-label">Texte alternatif</label>
                                    <input id="slide_alt_{{ $slide->id }}" name="alt_text" class="form-control" value="{{ $slide->alt_text }}" maxlength="255" required>
                                </div>
                                <div class="col-12">
                                    <label for="slide_caption_{{ $slide->id }}" class="form-label">Description</label>
                                    <textarea id="slide_caption_{{ $slide->id }}" name="caption" rows="2" class="form-control" maxlength="500">{{ $slide->caption }}</textarea>
                                </div>
                                <div class="col-md-7">
                                    <label for="slide_image_{{ $slide->id }}" class="form-label">Remplacer l’image (facultatif)</label>
                                    <input id="slide_image_{{ $slide->id }}" name="image_file" type="file" class="form-control" accept="image/jpeg,image/png,image/webp">
                                </div>
                                <div class="col-md-2">
                                    <label for="slide_order_{{ $slide->id }}" class="form-label">Ordre</label>
                                    <input id="slide_order_{{ $slide->id }}" name="sort_order" type="number" class="form-control" value="{{ $slide->sort_order }}" min="0" max="10000" required>
                                </div>
                                <div class="col-md-3 d-flex align-items-end">
                                    <div class="form-check mb-2">
                                        <input id="slide_active_{{ $slide->id }}" name="is_active" type="checkbox" class="form-check-input" value="1" @checked($slide->is_active)>
                                        <label for="slide_active_{{ $slide->id }}" class="form-check-label">Publié</label>
                                    </div>
                                </div>
                                <div class="col-12"><button type="submit" class="btn btn-arcadia-primary btn-sm">Enregistrer</button></div>
                            </form>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="arcadia-sage-band p-4">Aucune diapositive n’est encore enregistrée. Le carrousel public affichera un visuel de remplacement.</div>
                    </div>
                @endforelse
            </div>
        </section>

        <section class="arcadia-card p-4 mb-5">
            <h2 class="h4 mb-1">Horaires d’ouverture</h2>
            <p class="text-muted">Ces informations sont affichées immédiatement sur la page publique des horaires.</p>
            <form method="POST" action="{{ route('admin.hours.update') }}" class="row g-3">
                @csrf
                @method('PATCH')
                <div class="col-12 col-md-4">
                    <label for="opening_days" class="form-label">Jours d’ouverture</label>
                    <input
                        id="opening_days"
                        name="opening_days"
                        class="form-control @error('opening_days') is-invalid @enderror"
                        value="{{ old('opening_days', $hours->opening_days) }}"
                        maxlength="100"
                        required
                    >
                    @error('opening_days')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-6 col-md-2">
                    <label for="opens_at" class="form-label">Ouverture</label>
                    <input
                        id="opens_at"
                        name="opens_at"
                        type="time"
                        class="form-control @error('opens_at') is-invalid @enderror"
                        value="{{ old('opens_at', $hours->opens_at) }}"
                        required
                    >
                    @error('opens_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-6 col-md-2">
                    <label for="closes_at" class="form-label">Fermeture</label>
                    <input
                        id="closes_at"
                        name="closes_at"
                        type="time"
                        class="form-control @error('closes_at') is-invalid @enderror"
                        value="{{ old('closes_at', $hours->closes_at) }}"
                        required
                    >
                    @error('closes_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-6 col-md-2">
                    <label for="last_admission_at" class="form-label">Dernière admission</label>
                    <input
                        id="last_admission_at"
                        name="last_admission_at"
                        type="time"
                        class="form-control @error('last_admission_at') is-invalid @enderror"
                        value="{{ old('last_admission_at', $hours->last_admission_at) }}"
                        required
                    >
                    @error('last_admission_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-6 col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-arcadia-primary w-100">Enregistrer</button>
                </div>
            </form>
        </section>

        <section class="mb-5">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
                <div>
                    <h2 class="h3 mb-1">Habitats</h2>
                    <p class="text-muted mb-0">Créez et mettez à jour les espaces du zoo.</p>
                </div>
            </div>
            <div class="arcadia-card p-4 mb-4">
                <h3 class="h5 mb-3">Ajouter un habitat</h3>
                <form method="POST" action="{{ route('admin.habitats.store') }}" enctype="multipart/form-data" class="row g-3">
                    @csrf
                    <div class="col-md-4">
                        <label for="new_habitat_name" class="form-label">Nom</label>
                        <input id="new_habitat_name" name="name" class="form-control" value="{{ old('name') }}" maxlength="150" required>
                    </div>
                    <div class="col-md-6">
                        <label for="new_habitat_image" class="form-label">Image (chemin dans images/)</label>
                        <input id="new_habitat_image" name="image" class="form-control" value="{{ old('image') }}" placeholder="habitats/savane.jpg" maxlength="255">
                    </div>
                    <div class="col-md-6">
                        <label for="new_habitat_image_file" class="form-label">Ou charger une image</label>
                        <input id="new_habitat_image_file" name="image_file" type="file" class="form-control" accept="image/jpeg,image/png,image/webp">
                    </div>
                    <div class="col-md-6">
                        <label for="new_habitat_comment" class="form-label">Commentaire vétérinaire</label>
                        <input id="new_habitat_comment" name="vet_comment" class="form-control" value="{{ old('vet_comment') }}" maxlength="1500">
                    </div>
                    <div class="col-md-6">
                        <label for="new_habitat_description" class="form-label">Description</label>
                        <textarea id="new_habitat_description" name="description" rows="2" class="form-control" maxlength="1000">{{ old('description') }}</textarea>
                    </div>
                    <div class="col-12"><button type="submit" class="btn btn-arcadia-primary">Créer l’habitat</button></div>
                </form>
            </div>

            <div class="row g-3">
                @forelse ($habitats as $habitat)
                    <div class="col-12 col-lg-6">
                        <article class="arcadia-card p-4 h-100">
                            @if ($habitat->image_available)
                                <div class="arcadia-image-frame arcadia-admin-image mb-3">
                                    <img src="{{ $habitat->image_url }}" alt="Habitat {{ $habitat->name }}" class="arcadia-image-cover" data-image-fallback>
                                    <div class="arcadia-image-placeholder" data-image-placeholder hidden aria-hidden="true">Visuel indisponible</div>
                                </div>
                            @else
                                <div class="arcadia-image-placeholder arcadia-admin-image rounded-3 mb-3" role="img" aria-label="Visuel de l’habitat {{ $habitat->name }} indisponible">Habitat à découvrir</div>
                            @endif
                            <div class="d-flex justify-content-between gap-3">
                                <div>
                                    <h3 class="h5 mb-1">{{ $habitat->name }}</h3>
                                    <p class="small text-muted mb-2">{{ $habitat->animals->count() }} animal(aux)</p>
                                </div>
                                <form method="POST" action="{{ route('admin.habitats.destroy', $habitat) }}" data-confirm="Supprimer cet habitat ?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm" @disabled($habitat->animals->isNotEmpty())>Supprimer</button>
                                </form>
                            </div>
                            <p class="mb-2">{{ $habitat->description ?: 'Aucune description.' }}</p>
                            <p class="small mb-3"><strong>Avis vétérinaire :</strong> {{ $habitat->vet_comment ?: 'Non renseigné' }}</p>
                            <details>
                                <summary class="fw-bold text-success">Modifier cet habitat</summary>
                                <form method="POST" action="{{ route('admin.habitats.update', $habitat) }}" enctype="multipart/form-data" class="row g-3 mt-1">
                                    @csrf
                                    @method('PATCH')
                                    <div class="col-md-6">
                                        <label for="habitat_name_{{ $habitat->id }}" class="form-label">Nom</label>
                                        <input id="habitat_name_{{ $habitat->id }}" name="name" class="form-control" value="{{ $habitat->name }}" maxlength="150" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="habitat_image_{{ $habitat->id }}" class="form-label">Image (chemin dans images/)</label>
                                        <input id="habitat_image_{{ $habitat->id }}" name="image" class="form-control" value="{{ $habitat->image }}" maxlength="255">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="habitat_image_file_{{ $habitat->id }}" class="form-label">Remplacer par un fichier</label>
                                        <input id="habitat_image_file_{{ $habitat->id }}" name="image_file" type="file" class="form-control" accept="image/jpeg,image/png,image/webp">
                                    </div>
                                    <div class="col-12">
                                        <label for="habitat_description_{{ $habitat->id }}" class="form-label">Description</label>
                                        <textarea id="habitat_description_{{ $habitat->id }}" name="description" rows="2" class="form-control" maxlength="1000">{{ $habitat->description }}</textarea>
                                    </div>
                                    <div class="col-12">
                                        <label for="habitat_comment_{{ $habitat->id }}" class="form-label">Commentaire vétérinaire</label>
                                        <textarea id="habitat_comment_{{ $habitat->id }}" name="vet_comment" rows="2" class="form-control" maxlength="1500">{{ $habitat->vet_comment }}</textarea>
                                    </div>
                                    <div class="col-12"><button type="submit" class="btn btn-arcadia-primary btn-sm">Enregistrer</button></div>
                                </form>
                            </details>
                        </article>
                    </div>
                @empty
                    <div class="col-12"><p class="text-muted">Aucun habitat enregistré.</p></div>
                @endforelse
            </div>
        </section>

        <section class="mb-5">
            <h2 class="h3 mb-1">Animaux</h2>
            <p class="text-muted mb-3">Les historiques vétérinaires et alimentaires protègent la suppression.</p>
            <div class="arcadia-card p-4 mb-4">
                <h3 class="h5 mb-3">Ajouter un animal</h3>
                <form method="POST" action="{{ route('admin.animals.store') }}" enctype="multipart/form-data" class="row g-3">
                    @csrf
                    <div class="col-md-6 col-lg-3">
                        <label for="new_animal_name" class="form-label">Nom</label>
                        <input id="new_animal_name" name="name" class="form-control" value="{{ old('name') }}" maxlength="150" required>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <label for="new_animal_breed" class="form-label">Espèce / race</label>
                        <input id="new_animal_breed" name="breed" class="form-control" value="{{ old('breed') }}" maxlength="150" required>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <label for="new_animal_health" class="form-label">État sanitaire</label>
                        <input id="new_animal_health" name="health_state" class="form-control" value="{{ old('health_state') }}" maxlength="150" required>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <label for="new_animal_habitat" class="form-label">Habitat</label>
                        <select id="new_animal_habitat" name="habitat_id" class="form-select" required>
                            <option value="">Choisir un habitat</option>
                            @foreach ($habitats as $habitat)
                                <option value="{{ $habitat->id }}" @selected(old('habitat_id') == $habitat->id)>{{ $habitat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="new_animal_image" class="form-label">Image (chemin dans images/)</label>
                        <input id="new_animal_image" name="image" class="form-control" value="{{ old('image') }}" placeholder="animals/simba.jpg" maxlength="255">
                    </div>
                    <div class="col-md-6">
                        <label for="new_animal_image_file" class="form-label">Ou charger une image</label>
                        <input id="new_animal_image_file" name="image_file" type="file" class="form-control" accept="image/jpeg,image/png,image/webp">
                    </div>
                    <div class="col-12"><button type="submit" class="btn btn-arcadia-primary">Créer l’animal</button></div>
                </form>
            </div>
            <div class="arcadia-card p-3 p-md-4">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead><tr><th>Animal</th><th>Habitat</th><th>État sanitaire</th><th>Gestion</th></tr></thead>
                        <tbody>
                            @forelse ($animals as $animal)
                                <tr>
                                    <td>
                                        @if ($animal->image_available)
                                            <div class="arcadia-image-frame arcadia-admin-thumbnail mb-2">
                                                <img src="{{ $animal->image_url }}" alt="{{ $animal->name }}" class="arcadia-image-cover" data-image-fallback>
                                                <div class="arcadia-image-placeholder" data-image-placeholder hidden aria-hidden="true">Visuel indisponible</div>
                                            </div>
                                        @else
                                            <div class="arcadia-image-placeholder arcadia-admin-thumbnail rounded-3 mb-2" role="img" aria-label="Visuel de {{ $animal->name }} indisponible">{{ $animal->name }}</div>
                                        @endif
                                        <strong>{{ $animal->name }}</strong><div class="small text-muted">{{ $animal->breed }}</div>
                                    </td>
                                    <td>{{ $animal->habitat->name }}</td>
                                    <td><span class="badge arcadia-badge-health px-3 py-2">{{ $animal->health_state }}</span></td>
                                    <td>
                                        <details class="mb-2">
                                            <summary class="fw-bold text-success">Modifier</summary>
                                            <form method="POST" action="{{ route('admin.animals.update', $animal) }}" enctype="multipart/form-data" class="row g-2 mt-1">
                                                @csrf
                                                @method('PATCH')
                                                <div class="col-md-6">
                                                    <label for="animal_name_{{ $animal->id }}" class="form-label">Nom</label>
                                                    <input id="animal_name_{{ $animal->id }}" name="name" class="form-control form-control-sm" value="{{ $animal->name }}" maxlength="150" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="animal_breed_{{ $animal->id }}" class="form-label">Espèce / race</label>
                                                    <input id="animal_breed_{{ $animal->id }}" name="breed" class="form-control form-control-sm" value="{{ $animal->breed }}" maxlength="150" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="animal_health_{{ $animal->id }}" class="form-label">État sanitaire</label>
                                                    <input id="animal_health_{{ $animal->id }}" name="health_state" class="form-control form-control-sm" value="{{ $animal->health_state }}" maxlength="150" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="animal_habitat_{{ $animal->id }}" class="form-label">Habitat</label>
                                                    <select id="animal_habitat_{{ $animal->id }}" name="habitat_id" class="form-select form-select-sm" required>
                                                        @foreach ($habitats as $habitat)
                                                            <option value="{{ $habitat->id }}" @selected($animal->habitat_id === $habitat->id)>{{ $habitat->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-12">
                                                    <label for="animal_image_{{ $animal->id }}" class="form-label">Image (chemin dans images/)</label>
                                                    <input id="animal_image_{{ $animal->id }}" name="image" class="form-control form-control-sm" value="{{ $animal->image }}" maxlength="255">
                                                </div>
                                                <div class="col-12">
                                                    <label for="animal_image_file_{{ $animal->id }}" class="form-label">Ou charger une image</label>
                                                    <input id="animal_image_file_{{ $animal->id }}" name="image_file" type="file" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp">
                                                </div>
                                                <div class="col-12"><button type="submit" class="btn btn-arcadia-primary btn-sm">Enregistrer</button></div>
                                            </form>
                                        </details>
                                        <form method="POST" action="{{ route('admin.animals.destroy', $animal) }}" data-confirm="Supprimer la fiche de cet animal ?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm">Supprimer</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-muted">Aucun animal enregistré.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <div class="row g-4 mb-5">
            <div class="col-lg-5">
                <section class="arcadia-card p-4 h-100">
                    <h2 class="h4 mb-3">Consultations des fiches animales</h2>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead><tr><th>Animal</th><th class="text-end">Consultations</th></tr></thead>
                            <tbody>
                                @forelse ($animalViews as $view)
                                    <tr><td>{{ $view['name'] ?? 'Animal' }}</td><td class="text-end">{{ $view['views_count'] ?? 0 }}</td></tr>
                                @empty
                                    <tr><td colspan="2" class="text-muted">Aucune consultation enregistrée.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
            <div class="col-lg-7">
                <section class="arcadia-card p-4 h-100">
                    <h2 class="h4 mb-3">Rapports vétérinaires récents</h2>
                    <div class="list-group list-group-flush">
                        @forelse ($recentReports as $report)
                            <article class="list-group-item px-0">
                                <div class="d-flex justify-content-between gap-3">
                                    <strong>{{ $report->animal->name ?? 'Animal supprimé' }} · {{ $report->animal_state }}</strong>
                                    <time class="text-muted text-nowrap">{{ $report->visit_date?->format('d/m/Y') }}</time>
                                </div>
                                <p class="small text-muted mb-0">Dr {{ $report->veterinarian->name ?? '—' }} · {{ $report->details ?: 'Aucun détail.' }}</p>
                            </article>
                        @empty
                            <p class="text-muted mb-0">Aucun rapport vétérinaire enregistré.</p>
                        @endforelse
                    </div>
                </section>
            </div>
        </div>

        <section class="arcadia-card p-4">
            <h2 class="h4 mb-3">Consommations alimentaires récentes</h2>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Animal</th><th>Aliment</th><th>Quantité</th><th>Date</th><th>Employé</th></tr></thead>
                    <tbody>
                        @forelse ($recentConsumptions as $consumption)
                            <tr>
                                <td>{{ $consumption->animal->name ?? 'Animal supprimé' }}</td>
                                <td>{{ $consumption->food_name }}</td>
                                <td>{{ number_format($consumption->quantity_grams, 0, ',', ' ') }} g</td>
                                <td>{{ $consumption->consumed_at?->format('d/m/Y H:i') }}</td>
                                <td>{{ $consumption->employee->name ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-muted">Aucune consommation enregistrée.</td></tr>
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
