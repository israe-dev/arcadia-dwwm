<footer class="arcadia-footer mt-5">
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-12 col-md-6 col-lg-3">
                <h2 class="arcadia-footer-heading">Zoo Arcadia</h2>
                <p class="small mb-0">Un lieu de découverte et de sensibilisation à la biodiversité, où le bien-être animal guide chaque visite.</p>
            </div>
            <div class="col-6 col-md-6 col-lg-3">
                <h2 class="arcadia-footer-heading">À découvrir</h2>
                <ul class="list-unstyled small mb-0">
                    <li class="mb-2"><a href="{{ route('home') }}">Accueil et habitats</a></li>
                    <li class="mb-2"><a href="{{ route('hours') }}">Horaires et accès</a></li>
                    <li class="mb-2"><a href="{{ route('home') }}#services">Services du zoo</a></li>
                    <li><a href="{{ route('home') }}#contact">Contact</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-6 col-lg-3">
                <h2 class="arcadia-footer-heading">Préparer sa visite</h2>
                <ul class="list-unstyled small mb-0">
                    <li class="mb-2"><a href="{{ route('hours') }}">Horaires et dernière admission</a></li>
                    <li>Billetterie à l’accueil du zoo</li>
                </ul>
            </div>
            <div class="col-12 col-md-6 col-lg-3">
                <h2 class="arcadia-footer-heading">Espace équipe</h2>
                @auth
                    @if (auth()->user()->hasRole('admin'))
                        <a class="small" href="{{ route('admin.dashboard') }}">Administration</a>
                    @elseif (auth()->user()->hasRole('employee'))
                        <a class="small" href="{{ route('employee.dashboard') }}">Espace employé</a>
                    @elseif (auth()->user()->hasRole('veterinarian'))
                        <a class="small" href="{{ route('vet.dashboard') }}">Espace vétérinaire</a>
                    @else
                        <span class="small">Aucun espace associé à ce compte.</span>
                    @endif
                @else
                    <a class="small" href="{{ route('login') }}">Connexion de l’équipe</a>
                @endauth
                <p class="small mt-3 mb-0">Les informations de tarifs et d’accès spécifiques sont à confirmer auprès de l’accueil.</p>
            </div>
        </div>
        <div class="arcadia-footer-bottom mt-4 pt-3 d-flex flex-column flex-sm-row justify-content-between gap-2">
            <span class="small">&copy; {{ date('Y') }} Zoo Arcadia. Tous droits réservés. Mentions légales : Zoo Arcadia.</span>
            <span class="small">Les horaires peuvent évoluer lors de jours particuliers.</span>
        </div>
    </div>
</footer>
