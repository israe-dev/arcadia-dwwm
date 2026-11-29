<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\Habitat;
use App\Models\VeterinaryReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class VeterinarianController extends Controller
{
    public function dashboard(): View
    {
        $animals = Animal::with(['habitat', 'veterinaryReports' => fn ($q) => $q->latest('visit_date')])
            ->orderBy('name')
            ->get();
        $habitats = Habitat::with('animals')->orderBy('name')->get();

        return view('dashboards.veterinarian', compact('animals', 'habitats'));
    }

    public function storeReport(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'animal_id' => ['required', 'integer', 'exists:animals,id'],
            'visit_date' => ['required', 'date'],
            'animal_state' => ['required', 'string', 'max:150'],
            'proposed_food' => ['nullable', 'string', 'max:150'],
            'food_grams' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'details' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($validated, $request) {
            VeterinaryReport::create([
                'animal_id' => $validated['animal_id'],
                'user_id' => $request->user()->id,
                'visit_date' => $validated['visit_date'],
                'animal_state' => $validated['animal_state'],
                'proposed_food' => $validated['proposed_food'] ?? null,
                'food_grams' => $validated['food_grams'] ?? null,
                'details' => $validated['details'] ?? null,
            ]);

            // Maintient l'état sanitaire de l'animal aligné avec le dernier rapport vétérinaire
            Animal::where('id', $validated['animal_id'])->update([
                'health_state' => $validated['animal_state'],
            ]);
        });

        return back()->with('status', 'Rapport vétérinaire enregistré et état de l’animal mis à jour.');
    }

    public function updateHabitatComment(Request $request, Habitat $habitat): RedirectResponse
    {
        $validated = $request->validate([
            'vet_comment' => ['required', 'string', 'max:1500'],
        ]);

        $habitat->update([
            'vet_comment' => $validated['vet_comment'],
        ]);

        return back()->with('status', 'Commentaire vétérinaire sur l’habitat mis à jour.');
    }
}