<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\FoodConsumption;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function dashboard(): View
    {
        $animals = Animal::with('habitat')->orderBy('name')->get();
        $pendingReviews = Review::where('status', 'pending')->latest()->get();
        $recentConsumptions = FoodConsumption::with(['animal', 'employee'])
            ->latest('consumed_at')
            ->limit(20)
            ->get();

        return view('dashboards.employee', compact('animals', 'pendingReviews', 'recentConsumptions'));
    }

    public function storeFoodConsumption(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'animal_id' => ['required', 'integer', 'exists:animals,id'],
            'food_name' => ['required', 'string', 'max:150'],
            'quantity_grams' => ['required', 'integer', 'min:1', 'max:100000'],
            'consumed_at' => ['nullable', 'date'],
        ]);

        FoodConsumption::create([
            'animal_id' => $validated['animal_id'],
            'user_id' => $request->user()->id,
            'food_name' => $validated['food_name'],
            'quantity_grams' => $validated['quantity_grams'],
            'consumed_at' => $validated['consumed_at'] ?? now(),
        ]);

        return back()->with('status', 'Prise alimentaire enregistrée.');
    }

    public function updateAnimalImage(Request $request, Animal $animal): RedirectResponse
    {
        $validated = $request->validate([
            'image_file' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $directory = 'uploads/animals';
        $destination = public_path('images/'.$directory);
        File::ensureDirectoryExists($destination);

        $filename = Str::uuid()->toString().'.'.$validated['image_file']->extension();
        $validated['image_file']->move($destination, $filename);
        $animal->update(['image' => $directory.'/'.$filename]);

        return back()->with('status', 'Image de l’animal mise à jour. L’ancien fichier a été conservé.');
    }

    public function approveReview(Request $request, Review $review): RedirectResponse
    {
        $review->update([
            'status' => 'approved',
            'moderated_by' => $request->user()->id,
        ]);

        return back()->with('status', 'Avis approuvé et visible sur le site.');
    }

    public function rejectReview(Request $request, Review $review): RedirectResponse
    {
        // On trace l'action avant suppression ou on supprime l'avis non retenu
        $review->update(['moderated_by' => $request->user()->id]);
        $review->delete();

        return back()->with('status', 'Avis retiré.');
    }
}