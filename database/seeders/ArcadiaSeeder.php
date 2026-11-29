<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ArcadiaSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $passwordHash = '$2y$12$LBi3I4O/j85Zuw3cB8xd9ODh8DkFhd/hr9ZcRc7XAhRu2lW.xB2ZS';

        // 1. Rôles internes
        foreach (['admin', 'employee', 'veterinarian'] as $roleName) {
            DB::table('roles')->updateOrInsert(
                ['name' => $roleName],
                ['created_at' => $now, 'updated_at' => $now]
            );
        }

        $adminRoleId = DB::table('roles')->where('name', 'admin')->value('id');
        $employeeRoleId = DB::table('roles')->where('name', 'employee')->value('id');
        $vetRoleId = DB::table('roles')->where('name', 'veterinarian')->value('id');

        // 2. Utilisateurs internes (mot de passe : Password123!)
        $users = [
            [
                'role_id' => $adminRoleId,
                'name' => 'José Admin',
                'email' => 'admin@arcadia-zoo.fr',
                'password' => $passwordHash,
            ],
            [
                'role_id' => $employeeRoleId,
                'name' => 'Camille Employée',
                'email' => 'employe@arcadia-zoo.fr',
                'password' => $passwordHash,
            ],
            [
                'role_id' => $vetRoleId,
                'name' => 'Dr Léa Vétérinaire',
                'email' => 'veto@arcadia-zoo.fr',
                'password' => $passwordHash,
            ],
        ];

        foreach ($users as $user) {
            DB::table('users')->updateOrInsert(
                ['email' => $user['email']],
                array_merge($user, ['created_at' => $now, 'updated_at' => $now])
            );
        }

        $employeeId = DB::table('users')->where('email', 'employe@arcadia-zoo.fr')->value('id');
        $vetId = DB::table('users')->where('email', 'veto@arcadia-zoo.fr')->value('id');

        // 3. Habitats
        $habitats = [
            [
                'name' => 'Savane',
                'description' => 'Grandes plaines ensoleillées inspirées des écosystèmes africains.',
                'image' => 'habitats/savane.jpg',
                'vet_comment' => 'Sol et végétation stables, surveillance hydrique continue.',
            ],
            [
                'name' => 'Jungle',
                'description' => 'Végétation dense, humidité contrôlée et zones ombragées.',
                'image' => 'habitats/jungle.jpg',
                'vet_comment' => 'Bon niveau d\'hygrométrie, aucun point critique relevé.',
            ],
            [
                'name' => 'Marais',
                'description' => 'Zones humides et bassins adaptés aux espèces semi-aquatiques.',
                'image' => 'habitats/marais.jpg',
                'vet_comment' => 'Qualité de l\'eau vérifiée, berges en bon état.',
            ],
        ];

        foreach ($habitats as $habitat) {
            DB::table('habitats')->updateOrInsert(
                ['name' => $habitat['name']],
                array_merge($habitat, ['created_at' => $now, 'updated_at' => $now])
            );
        }

        $savaneId = DB::table('habitats')->where('name', 'Savane')->value('id');
        $jungleId = DB::table('habitats')->where('name', 'Jungle')->value('id');
        $maraisId = DB::table('habitats')->where('name', 'Marais')->value('id');

        // 4. Animaux
        $animals = [
            [
                'habitat_id' => $savaneId,
                'name' => 'Simba',
                'breed' => 'Lion d\'Afrique',
                'health_state' => 'Bon état',
                'image' => 'animals/simba.jpg',
            ],
            [
                'habitat_id' => $savaneId,
                'name' => 'Zara',
                'breed' => 'Girafe réticulée',
                'health_state' => 'Surveillance légère',
                'image' => 'animals/zara.jpg',
            ],
            [
                'habitat_id' => $jungleId,
                'name' => 'Koko',
                'breed' => 'Gorille des plaines',
                'health_state' => 'Bon état',
                'image' => 'animals/koko.jpg',
            ],
            [
                'habitat_id' => $maraisId,
                'name' => 'Bobo',
                'breed' => 'Hippopotame amphibie',
                'health_state' => 'Bon état',
                'image' => 'animals/bobo.jpg',
            ],
        ];

        foreach ($animals as $animal) {
            DB::table('animals')->updateOrInsert(
                ['name' => $animal['name'], 'habitat_id' => $animal['habitat_id']],
                array_merge($animal, ['created_at' => $now, 'updated_at' => $now])
            );
        }

        $simbaId = DB::table('animals')->where('name', 'Simba')->value('id');
        $zaraId = DB::table('animals')->where('name', 'Zara')->value('id');
        $kokoId = DB::table('animals')->where('name', 'Koko')->value('id');

        // 5. Services
        $services = [
            [
                'name' => 'Restauration',
                'description' => 'Espace restauration proposant des options locales et familiales.',
            ],
            [
                'name' => 'Visite guidée gratuite',
                'description' => 'Visite commentée des habitats avec un soigneur selon les créneaux.',
            ],
            [
                'name' => 'Visite en petit train',
                'description' => 'Parcours panoramique à travers les principaux secteurs du zoo.',
            ],
        ];

        foreach ($services as $service) {
            DB::table('services')->updateOrInsert(
                ['name' => $service['name']],
                array_merge($service, ['created_at' => $now, 'updated_at' => $now])
            );
        }

        // 6. Rapports vétérinaires
        $reports = [
            [
                'animal_id' => $simbaId,
                'user_id' => $vetId,
                'visit_date' => '2026-11-27',
                'animal_state' => 'Bon état',
                'proposed_food' => 'Viande fraîche',
                'food_grams' => 4500,
                'details' => 'Examen clinique normal, pelage brillant.',
            ],
            [
                'animal_id' => $zaraId,
                'user_id' => $vetId,
                'visit_date' => '2026-11-28',
                'animal_state' => 'Surveillance légère',
                'proposed_food' => 'Feuilles d\'acacia et légumes',
                'food_grams' => 6000,
                'details' => 'Légère raideur sur un membre antérieur à recontrôler.',
            ],
        ];

        foreach ($reports as $report) {
            DB::table('veterinary_reports')->updateOrInsert(
                ['animal_id' => $report['animal_id'], 'visit_date' => $report['visit_date']],
                array_merge($report, ['created_at' => $now, 'updated_at' => $now])
            );
        }

        // 7. Consommations alimentaires
        $consumptions = [
            [
                'animal_id' => $simbaId,
                'user_id' => $employeeId,
                'consumed_at' => '2026-11-28 09:30:00',
                'food_name' => 'Viande fraîche',
                'quantity_grams' => 4200,
            ],
            [
                'animal_id' => $kokoId,
                'user_id' => $employeeId,
                'consumed_at' => '2026-11-28 10:15:00',
                'food_name' => 'Fruits et feuilles',
                'quantity_grams' => 3500,
            ],
        ];

        foreach ($consumptions as $consumption) {
            DB::table('food_consumptions')->updateOrInsert(
                ['animal_id' => $consumption['animal_id'], 'consumed_at' => $consumption['consumed_at']],
                array_merge($consumption, ['created_at' => $now, 'updated_at' => $now])
            );
        }

        // 8. Avis visiteurs
        $reviews = [
            [
                'moderated_by' => $employeeId,
                'pseudo' => 'ClaireM',
                'comment' => 'Zoo très propre, habitats spacieux et équipe accueillante.',
                'status' => 'approved',
            ],
            [
                'moderated_by' => null,
                'pseudo' => 'Lucas_75',
                'comment' => 'Super moment en famille, surtout la zone de la savane.',
                'status' => 'pending',
            ],
        ];

        foreach ($reviews as $review) {
            DB::table('reviews')->updateOrInsert(
                ['pseudo' => $review['pseudo']],
                array_merge($review, ['created_at' => $now, 'updated_at' => $now])
            );
        }

        // 9. Messages de contact
        $messages = [
            [
                'title' => 'Question sur les visites guidées',
                'description' => 'Bonjour, faut-il réserver à l\'avance pour la visite guidée gratuite ?',
                'sender_email' => 'visiteur.test@exemple.fr',
                'sent_at' => '2026-11-28 08:45:00',
            ],
        ];

        foreach ($messages as $message) {
            DB::table('contact_messages')->updateOrInsert(
                ['sender_email' => $message['sender_email'], 'sent_at' => $message['sent_at']],
                array_merge($message, ['created_at' => $now, 'updated_at' => $now])
            );
        }
    }
}