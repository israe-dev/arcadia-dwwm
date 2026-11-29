<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\ContactMessage;
use App\Models\Habitat;
use App\Models\HomepageSlide;
use App\Models\Review;
use App\Models\Service;
use App\Models\ZooHours;
use App\Services\AnimalViewCounterService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicZooController extends Controller
{
    public function home(): View
    {
        $habitats = Habitat::with('animals')->get();
        $homepageSlides = HomepageSlide::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
        $services = Service::all();
        $approvedReviews = Review::where('status', 'approved')
            ->latest()
            ->get();

        return view('zoo.home', compact('habitats', 'homepageSlides', 'services', 'approvedReviews'));
    }

    public function hours(): View
    {
        $hours = ZooHours::current();

        return view('zoo.hours', compact('hours'));
    }

    public function showAnimal(Animal $animal, AnimalViewCounterService $viewCounter): View
    {
        $animal->load([
            'habitat',
            'veterinaryReports' => fn ($query) => $query->latest('visit_date'),
        ]);

        // Incrémente le compteur de consultation dans le stockage non relationnel
        $viewsCount = $viewCounter->incrementView($animal->id, $animal->name);

        return view('zoo.animal', compact('animal', 'viewsCount'));
    }

    public function storeReview(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'pseudo' => ['required', 'string', 'max:100'],
            'comment' => ['required', 'string', 'max:1000'],
        ]);

        // Tout nouvel avis reste en attente jusqu'à validation par un employé
        Review::create([
            'pseudo' => $validated['pseudo'],
            'comment' => $validated['comment'],
            'status' => 'pending',
            'moderated_by' => null,
        ]);

        $message = 'Votre avis a bien été envoyé et sera publié après validation.';

        if ($request->expectsJson()) {
            return response()->json(['message' => $message], 201);
        }

        return back()->with('status', $message);
    }

    public function storeContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'sender_email' => ['required', 'email', 'max:150'],
            'description' => ['required', 'string', 'max:2000'],
        ]);

        ContactMessage::create([
            'title' => $validated['title'],
            'sender_email' => $validated['sender_email'],
            'description' => $validated['description'],
            'sent_at' => now(),
        ]);

        return back()->with('status', 'Votre message a bien été transmis à l’équipe du zoo.');
    }
}