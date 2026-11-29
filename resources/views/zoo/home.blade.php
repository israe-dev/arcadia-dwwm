<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zoo Arcadia — Accueil</title>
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
                            <a class="nav-link active" href="{{ route('home') }}">Accueil</a>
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
        @if (session('status'))
            <div class="alert alert-success" role="alert">
                {{ session('status') }}
            </div>
        @endif

        <section class="mb-5">
            <h1 class="h2 mb-4">Habitats et animaux</h1>
            <div class="row g-4">
                @forelse ($habitats as $habitat)
                    <div class="col-12 col-md-6 col-lg-4">
                        <article class="card arcadia-card h-100 p-3">
                            <h2 class="h5">{{ $habitat->name }}</h2>
                            <p class="text-muted small">{{ $habitat->description }}</p>

                            @if ($habitat->vet_comment)
                                <p class="small bg-light p-2 rounded">
                                    <strong>Avis vétérinaire :</strong> {{ $habitat->vet_comment }}
                                </p>
                            @endif

                            <ul class="list-group list-group-flush mt-auto">
                                @forelse ($habitat->animals as $animal)
                                    <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                                        <a href="{{ route('animals.show', $animal) }}" class="fw-medium text-decoration-none">
                                            {{ $animal->name }}
                                        </a>
                                        <span class="badge arcadia-badge-health">{{ $animal->health_state }}</span>
                                    </li>
                                @empty
                                    <li class="list-group-item px-0 text-muted small">Aucun animal enregistré dans cet habitat.</li>
                                @endforelse
                            </ul>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <p class="text-muted">Aucun habitat disponible pour le moment.</p>
                    </div>
                @endforelse
            </div>
        </section>

        <section class="mb-5">
            <h2 class="h4 mb-3">Services du zoo</h2>
            <div class="row g-3">
                @forelse ($services as $service)
                    <div class="col-12 col-md-4">
                        <div class="card arcadia-card h-100 p-3">
                            <h3 class="h6">{{ $service->name }}</h3>
                            <p class="mb-0 small text-muted">{{ $service->description }}</p>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <p class="text-muted">Aucun service renseigné.</p>
                    </div>
                @endforelse
            </div>
        </section>

        <section class="mb-5">
            <h2 class="h4 mb-3">Avis des visiteurs</h2>
            <div class="row g-4">
                <div class="col-12 col-lg-7">
                    @forelse ($approvedReviews as $review)
                        <div class="card arcadia-card p-3 mb-3">
                            <blockquote class="arcadia-quote">
                                <p class="mb-1">{{ $review->comment }}</p>
                                <footer class="blockquote-footer mb-0">{{ $review->pseudo }}</footer>
                            </blockquote>
                        </div>
                    @empty
                        <p class="text-muted">Aucun avis validé pour l'instant.</p>
                    @endforelse
                </div>

                <div class="col-12 col-lg-5">
                    <div class="card arcadia-card p-3">
                        <h3 class="h5 mb-3">Laisser un avis</h3>
                        <form action="{{ route('reviews.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="pseudo" class="form-label">Pseudo</label>
                                <input id="pseudo" name="pseudo" type="text" class="form-control" value="{{ old('pseudo') }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="comment" class="form-label">Votre avis</label>
                                <textarea id="comment" name="comment" rows="3" class="form-control" required>{{ old('comment') }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Envoyer l'avis</button>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <section>
            <div class="card arcadia-card p-3 p-md-4">
                <h2 class="h4 mb-3">Contact</h2>
                <form action="{{ route('contact.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="title" class="form-label">Sujet</label>
                            <input id="title" name="title" type="text" class="form-control" value="{{ old('title') }}" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="sender_email" class="form-label">Votre e-mail</label>
                            <input id="sender_email" name="sender_email" type="email" class="form-control" value="{{ old('sender_email') }}" required>
                        </div>
                        <div class="col-12">
                            <label for="description" class="form-label">Message</label>
                            <textarea id="description" name="description" rows="4" class="form-control" required>{{ old('description') }}</textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">Envoyer le message</button>
                        </div>
                    </div>
                </form>
            </div>
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>