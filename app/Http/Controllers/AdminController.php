<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\ContactMessage;
use App\Models\FoodConsumption;
use App\Models\Habitat;
use App\Models\HomepageSlide;
use App\Models\Review;
use App\Models\Service;
use App\Models\VeterinaryReport;
use App\Models\ZooHours;
use App\Services\AnimalViewCounterService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class AdminController extends Controller
{
    public function dashboard(AnimalViewCounterService $viewCounter): View
    {
        $stats = [
            'habitats_count' => Habitat::count(),
            'animals_count' => Animal::count(),
            'reports_count' => VeterinaryReport::count(),
            'consumptions_count' => FoodConsumption::count(),
            'pending_reviews_count' => Review::where('status', 'pending')->count(),
            'messages_count' => ContactMessage::count(),
            'services_count' => Service::count(),
        ];

        $hours = ZooHours::current();
        $homepageSlides = HomepageSlide::orderBy('sort_order')->orderBy('id')->get();
        $animalViews = $viewCounter->getAllStats();
        $habitats = Habitat::with('animals')->orderBy('name')->get();
        $animals = Animal::with('habitat')->orderBy('name')->get();
        $recentReports = VeterinaryReport::with(['animal', 'veterinarian'])
            ->latest('visit_date')
            ->limit(10)
            ->get();
        $recentConsumptions = FoodConsumption::with(['animal', 'employee'])
            ->latest('consumed_at')
            ->limit(10)
            ->get();

        return view('dashboards.admin', compact(
            'stats',
            'animalViews',
            'recentReports',
            'recentConsumptions',
            'habitats',
            'animals',
            'hours',
            'homepageSlides',
        ));
    }

    public function updateHours(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'opening_days' => ['required', 'string', 'max:100'],
            'opens_at' => ['required', 'date_format:H:i'],
            'closes_at' => ['required', 'date_format:H:i', 'after:opens_at'],
            'last_admission_at' => [
                'required',
                'date_format:H:i',
                'after:opens_at',
                'before:closes_at',
            ],
        ]);

        $hours = ZooHours::current();
        $hours->fill($validated);
        $hours->save();

        return back()->with('status', 'Les horaires d’ouverture ont été mis à jour.');
    }

    public function storeHomepageSlide(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'caption' => ['nullable', 'string', 'max:500'],
            'alt_text' => ['required', 'string', 'max:255'],
            'image_file' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:10000'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $validated = $this->storeImageUpload($validated, 'uploads/slides');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active');

        HomepageSlide::create($validated);

        return back()->with('status', 'Visuel ajouté au carrousel d’accueil.');
    }

    public function updateHomepageSlide(Request $request, HomepageSlide $homepageSlide): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'caption' => ['nullable', 'string', 'max:500'],
            'alt_text' => ['required', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:10000'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $validated = $this->storeImageUpload($validated, 'uploads/slides');
        $validated['is_active'] = $request->boolean('is_active');
        $homepageSlide->update($validated);

        return back()->with('status', 'Visuel du carrousel mis à jour.');
    }

    public function destroyHomepageSlide(HomepageSlide $homepageSlide): RedirectResponse
    {
        $homepageSlide->delete();

        return back()->with('status', 'Visuel retiré du carrousel. Le fichier image est conservé.');
    }

    public function storeHabitat(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150', Rule::unique('habitats', 'name')],
            'description' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'string', 'max:255', 'regex:/^(?!.*\.\.)[A-Za-z0-9._\/-]+$/'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'vet_comment' => ['nullable', 'string', 'max:1500'],
        ]);

        $validated = $this->storeImageUpload($validated, 'uploads/habitats');
        Habitat::create($validated);

        return back()->with('status', 'Habitat créé.');
    }

    public function updateHabitat(Request $request, Habitat $habitat): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150', Rule::unique('habitats', 'name')->ignore($habitat->id)],
            'description' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'string', 'max:255', 'regex:/^(?!.*\.\.)[A-Za-z0-9._\/-]+$/'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'vet_comment' => ['nullable', 'string', 'max:1500'],
        ]);

        $validated = $this->storeImageUpload($validated, 'uploads/habitats');
        $habitat->update($validated);

        return back()->with('status', 'Habitat mis à jour.');
    }

    public function destroyHabitat(Habitat $habitat): RedirectResponse
    {
        if ($habitat->animals()->exists()) {
            return back()->withErrors([
                'habitat' => 'Cet habitat contient encore des animaux et ne peut pas être supprimé.',
            ]);
        }

        $habitat->delete();

        return back()->with('status', 'Habitat supprimé.');
    }

    public function storeAnimal(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'habitat_id' => ['required', 'integer', 'exists:habitats,id'],
            'name' => [
                'required',
                'string',
                'max:150',
                Rule::unique('animals', 'name')->where('habitat_id', $request->input('habitat_id')),
            ],
            'breed' => ['required', 'string', 'max:150'],
            'health_state' => ['required', 'string', 'max:150'],
            'image' => ['nullable', 'string', 'max:255', 'regex:/^(?!.*\.\.)[A-Za-z0-9._\/-]+$/'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $validated = $this->storeImageUpload($validated, 'uploads/animals');
        Animal::create($validated);

        return back()->with('status', 'Animal créé.');
    }

    public function updateAnimal(Request $request, Animal $animal): RedirectResponse
    {
        $validated = $request->validate([
            'habitat_id' => ['required', 'integer', 'exists:habitats,id'],
            'name' => [
                'required',
                'string',
                'max:150',
                Rule::unique('animals', 'name')
                    ->where('habitat_id', $request->input('habitat_id'))
                    ->ignore($animal->id),
            ],
            'breed' => ['required', 'string', 'max:150'],
            'health_state' => ['required', 'string', 'max:150'],
            'image' => ['nullable', 'string', 'max:255', 'regex:/^(?!.*\.\.)[A-Za-z0-9._\/-]+$/'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $validated = $this->storeImageUpload($validated, 'uploads/animals');
        $animal->update($validated);

        return back()->with('status', 'Fiche animal mise à jour.');
    }

    public function destroyAnimal(Animal $animal): RedirectResponse
    {
        if ($animal->veterinaryReports()->exists() || $animal->foodConsumptions()->exists()) {
            return back()->withErrors([
                'animal' => 'Cet animal possède un historique vétérinaire ou alimentaire et ne peut pas être supprimé.',
            ]);
        }

        $animal->delete();

        return back()->with('status', 'Animal supprimé.');
    }

    private function storeImageUpload(array $validated, string $directory): array
    {
        $upload = $validated['image_file'] ?? null;
        unset($validated['image_file']);

        if ($upload instanceof UploadedFile) {
            $path = $upload->store($directory, 'public');

            if (!is_string($path)) {
                throw new RuntimeException('Le stockage du fichier image a échoué.');
            }

            $validated['image'] = $path;
        }

        return $validated;
    }
}