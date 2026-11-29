<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Zoo Arcadia — Accueil</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/arcadia.css') }}">
</head>
<body>
    @include('partials.zoo-navbar')

    <main class="container arcadia-section">
        @if (session('status'))
            <div class="alert alert-success" role="status">{{ session('status') }}</div>
        @endif

        @if ($homepageSlides->isNotEmpty())
            <section id="homeCarousel" class="carousel slide arcadia-carousel mb-5" data-bs-ride="carousel" data-bs-interval="6000" aria-label="À la découverte du Zoo Arcadia">
                @if ($homepageSlides->count() > 1)
                    <div class="carousel-indicators">
                        @foreach ($homepageSlides as $slide)
                            <button
                                type="button"
                                data-bs-target="#homeCarousel"
                                data-bs-slide-to="{{ $loop->index }}"
                                class="{{ $loop->first ? 'active' : '' }}"
                                @if ($loop->first) aria-current="true" @endif
                                aria-label="Afficher la diapositive {{ $loop->iteration }}"
                            ></button>
                        @endforeach
                    </div>
                @endif
                <div class="carousel-inner">
                    @foreach ($homepageSlides as $slide)
                        <article class="carousel-item {{ $loop->first ? 'active' : '' }}" aria-roledescription="diapositive">
                            <div class="arcadia-carousel-media">
                                @if ($slide->image_available)
                                    <img src="{{ $slide->image_url }}" alt="{{ $slide->alt_text }}" class="arcadia-carousel-image" data-image-fallback>
                                    <div class="arcadia-image-placeholder arcadia-carousel-placeholder" data-image-placeholder hidden aria-hidden="true">Visuel indisponible</div>
                                @else
                                    <div class="arcadia-image-placeholder arcadia-carousel-placeholder" role="img" aria-label="Visuel indisponible">{{ $slide->title }}</div>
                                @endif
                            </div>
                            <div class="carousel-caption arcadia-carousel-caption text-start">
                                <p class="text-uppercase small fw-bold mb-2">La nature au cœur de l’expérience</p>
                                <h1 class="display-5 fw-bold">{{ $slide->title }}</h1>
                                @if ($slide->caption)
                                    <p class="lead d-none d-sm-block">{{ $slide->caption }}</p>
                                @endif
                                <a href="#habitats" class="btn btn-arcadia-accent">Explorer le zoo</a>
                            </div>
                        </article>
                    @endforeach
                </div>
                @if ($homepageSlides->count() > 1)
                    <button class="carousel-control-prev" type="button" data-bs-target="#homeCarousel" data-bs-slide="prev" aria-label="Diapositive précédente">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#homeCarousel" data-bs-slide="next" aria-label="Diapositive suivante">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    </button>
                @endif
            </section>
        @else
            <section class="arcadia-home-hero p-4 p-md-5 mb-5">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <p class="text-uppercase fw-bold small mb-2">La nature au cœur de l’expérience</p>
                        <h1 class="display-5 fw-bold mb-3">Bienvenue au Zoo Arcadia</h1>
                        <p class="lead mb-4">Partez à la rencontre d’animaux fascinants et découvrez des habitats pensés pour leur bien-être.</p>
                        <a href="#habitats" class="btn btn-arcadia-accent btn-lg">Explorer le zoo</a>
                    </div>
                    <div class="col-lg-4">
                        <div class="arcadia-sage-band p-4 text-center">
                            <img src="{{ asset('images/logo-arcadia-vert.png') }}" alt="" class="img-fluid arcadia-logo-auth">
                            <p class="mt-3 mb-0 text-dark">Observer, comprendre et préserver la biodiversité.</p>
                        </div>
                    </div>
                </div>
            </section>
        @endif

        <section id="habitats" class="mb-5">
            <div class="mb-3">
                <h2 class="h3 arcadia-section-heading">Habitats et pensionnaires</h2>
                <p class="text-muted mb-0">Retrouvez les animaux et leur état sanitaire communiqué par l’équipe vétérinaire.</p>
            </div>

            <div class="arcadia-filter-panel p-3 mb-4" data-animal-filter>
                <div class="row g-3">
                    <div class="col-md-7">
                        <label for="animalSearch" class="form-label fw-bold">Rechercher un animal</label>
                        <input id="animalSearch" type="search" class="form-control" placeholder="Nom, espèce ou état sanitaire" data-animal-search>
                    </div>
                    <div class="col-md-5">
                        <label for="habitatFilter" class="form-label fw-bold">Filtrer par habitat</label>
                        <select id="habitatFilter" class="form-select" data-habitat-select>
                            <option value="">Tous les habitats</option>
                            @foreach ($habitats as $habitat)
                                <option value="{{ $habitat->id }}">{{ $habitat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                @forelse ($habitats as $habitat)
                    <div class="col-12 col-xl-6">
                        <article class="arcadia-card h-100 overflow-hidden">
                            @if ($habitat->image_available)
                                <div class="arcadia-image-frame arcadia-habitat-image">
                                    <img src="{{ $habitat->image_url }}" alt="Habitat {{ $habitat->name }}" class="arcadia-image-cover" data-image-fallback>
                                    <div class="arcadia-image-placeholder" data-image-placeholder hidden aria-hidden="true">Visuel indisponible</div>
                                </div>
                            @else
                                <div class="arcadia-image-placeholder arcadia-habitat-image" role="img" aria-label="Visuel de l’habitat {{ $habitat->name }} indisponible">Habitat à découvrir</div>
                            @endif
                            <div class="p-4">
                                <h3 class="h4">{{ $habitat->name }}</h3>
                                <p class="text-muted">{{ $habitat->description ?: 'Découvrez cet espace naturel du zoo.' }}</p>
                                @if ($habitat->vet_comment)
                                    <div class="arcadia-sage-band p-3 mb-3">
                                        <strong>Avis vétérinaire</strong>
                                        <p class="mb-0 mt-1">{{ $habitat->vet_comment }}</p>
                                    </div>
                                @endif
                                <div class="row g-3">
                                    @forelse ($habitat->animals as $animal)
                                        <div class="col-12 col-md-6" data-animal-item data-habitat="{{ $habitat->id }}" data-search="{{ $animal->name }} {{ $animal->breed }} {{ $animal->health_state }}">
                                            <article class="card arcadia-card h-100 overflow-hidden">
                                                @if ($animal->image_available)
                                                    <div class="arcadia-image-frame arcadia-animal-image">
                                                        <img src="{{ $animal->image_url }}" alt="{{ $animal->name }}" class="arcadia-image-cover" data-image-fallback>
                                                        <div class="arcadia-image-placeholder" data-image-placeholder hidden aria-hidden="true">Visuel indisponible</div>
                                                    </div>
                                                @else
                                                    <div class="arcadia-image-placeholder arcadia-animal-image" role="img" aria-label="Visuel de {{ $animal->name }} indisponible">{{ $animal->name }}</div>
                                                @endif
                                                <div class="card-body d-flex flex-column">
                                                    <h4 class="h5 mb-1">{{ $animal->name }}</h4>
                                                    <p class="text-muted small mb-2">{{ $animal->breed }}</p>
                                                    <p class="mb-3"><span class="badge arcadia-badge-health px-3 py-2">{{ $animal->health_state }}</span></p>
                                                    <a href="{{ route('animals.show', $animal) }}" class="btn btn-arcadia-primary btn-sm mt-auto">Découvrir sa fiche</a>
                                                </div>
                                            </article>
                                        </div>
                                    @empty
                                        <div class="col-12"><p class="text-muted mb-0">Aucun animal enregistré dans cet habitat.</p></div>
                                    @endforelse
                                </div>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12"><p class="text-muted">Aucun habitat disponible pour le moment.</p></div>
                @endforelse
            </div>
        </section>

        <section id="services" class="mb-5">
            <div class="mb-3">
                <h2 class="h3 arcadia-section-heading">Les services du zoo</h2>
                <p class="text-muted mb-0">Tout pour profiter pleinement de votre visite.</p>
            </div>
            <div class="row g-3">
                @forelse ($services as $service)
                    <div class="col-12 col-md-6 col-lg-4">
                        <article class="arcadia-card h-100 p-4">
                            <h3 class="h5">{{ $service->name }}</h3>
                            <p class="text-muted mb-0">{{ $service->description }}</p>
                        </article>
                    </div>
                @empty
                    <div class="col-12"><p class="text-muted">Les informations sur les services seront bientôt disponibles.</p></div>
                @endforelse
            </div>
        </section>

        <section id="avis" class="mb-5">
            <div class="mb-3">
                <h2 class="h3 arcadia-section-heading">Les avis des visiteurs</h2>
                <p class="text-muted mb-0">Les avis publiés sont modérés par notre équipe.</p>
            </div>
            <div class="row g-4">
                <div class="col-12 col-lg-7">
                    <div class="row g-3">
                        @forelse ($approvedReviews as $review)
                            <div class="col-12 col-md-6">
                                <article class="arcadia-card arcadia-review-card p-4">
                                    <blockquote class="arcadia-quote">
                                        <p class="mb-2">{{ $review->comment }}</p>
                                        <footer class="blockquote-footer mb-0">{{ $review->pseudo }}</footer>
                                    </blockquote>
                                </article>
                            </div>
                        @empty
                            <div class="col-12"><p class="text-muted">Aucun avis validé pour l’instant.</p></div>
                        @endforelse
                    </div>
                </div>
                <div class="col-12 col-lg-5">
                    <section class="arcadia-card p-4 h-100">
                        <h3 class="h5 mb-3">Partager votre expérience</h3>
                        <div class="alert arcadia-feedback mb-3" role="status" aria-live="polite" data-review-feedback></div>
                        <form action="{{ route('reviews.store') }}" method="POST" data-async-review>
                            @csrf
                            <div class="mb-3">
                                <label for="pseudo" class="form-label fw-bold">Votre pseudo</label>
                                <input id="pseudo" name="pseudo" type="text" class="form-control" maxlength="100" required>
                            </div>
                            <div class="mb-3">
                                <label for="comment" class="form-label fw-bold">Votre avis</label>
                                <textarea id="comment" name="comment" rows="4" class="form-control" maxlength="1000" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-arcadia-primary w-100">Envoyer mon avis</button>
                            <p class="small text-muted mt-2 mb-0">Votre avis sera publié après validation par un employé.</p>
                        </form>
                    </section>
                </div>
            </div>
        </section>

        <section id="contact">
            <div class="arcadia-card p-4 p-md-5">
                <div class="mb-3">
                    <h2 class="h3 arcadia-section-heading">Nous contacter</h2>
                    <p class="text-muted mb-0">Une question sur votre visite ? Écrivez-nous.</p>
                </div>
                <form action="{{ route('contact.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="title" class="form-label fw-bold">Sujet</label>
                            <input id="title" name="title" type="text" class="form-control" maxlength="150" value="{{ old('title') }}" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="sender_email" class="form-label fw-bold">Adresse e-mail</label>
                            <input id="sender_email" name="sender_email" type="email" class="form-control" maxlength="150" value="{{ old('sender_email') }}" required>
                        </div>
                        <div class="col-12">
                            <label for="description" class="form-label fw-bold">Message</label>
                            <textarea id="description" name="description" rows="4" class="form-control" maxlength="2000" required>{{ old('description') }}</textarea>
                        </div>
                        <div class="col-12"><button type="submit" class="btn btn-arcadia-primary">Envoyer le message</button></div>
                    </div>
                </form>
            </div>
        </section>
    </main>

    @include('partials.zoo-footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @vite('resources/js/app.js')
</body>
</html>
