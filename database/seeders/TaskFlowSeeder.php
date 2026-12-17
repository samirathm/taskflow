<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TaskFlowSeeder extends Seeder
{
    public function run(): void
    {
        $lead = User::firstOrCreate(
            ['email' => 'samirath@taskflow.local'],
            [
                'name' => 'Samirath Adam',
                'password' => Hash::make('password123'),
            ]
        );

        $teammate = User::firstOrCreate(
            ['email' => 'koffi@taskflow.local'],
            [
                'name' => 'Koffi Mensah',
                'password' => Hash::make('password123'),
            ]
        );

        $project = Project::firstOrCreate(
            ['name' => 'TaskFlow — Sprint 4'],
            [
                'description' => 'Suivi des tâches en tableau Kanban et analyse de l’avancement.',
                'owner_id' => $lead->id,
            ]
        );

        if ($project->tasks()->count() > 0) {
            return;
        }

        $today = Carbon::today();

        $sampleTasks = [
            ['title' => 'Structurer les routes et contrôleurs principaux', 'description' => 'Organiser la navigation entre projets, tableau Kanban et statistiques.', 'status' => 'done', 'priority' => 'high', 'due_date' => $today->copy()->subDays(2), 'assigned_to' => $lead->id],
            ['title' => 'Définir le modèle de données User, Project et Task', 'description' => 'Vérifier les clés étrangères et relations Eloquent.', 'status' => 'done', 'priority' => 'high', 'due_date' => $today->copy()->subDays(3), 'assigned_to' => $teammate->id],
            ['title' => 'Préparer le jeu de données initial avec Seeder', 'description' => 'Créer des tâches réalistes sur plusieurs états.', 'status' => 'done', 'priority' => 'medium', 'due_date' => $today->copy()->subDay(), 'assigned_to' => $lead->id],
            ['title' => 'Mettre en place le changement d’état des tâches', 'description' => 'Permettre le passage fluide entre À faire, En cours et Terminé.', 'status' => 'in_progress', 'priority' => 'high', 'due_date' => $today->copy()->addDays(1), 'assigned_to' => $teammate->id],
            ['title' => 'Construire la vue analytique d’avancement', 'description' => 'Afficher les indicateurs clés et les courbes de suivi.', 'status' => 'in_progress', 'priority' => 'high', 'due_date' => $today->copy()->addDays(2), 'assigned_to' => $lead->id],
            ['title' => 'Soigner la mise en page Blade et Tailwind', 'description' => 'Garder une interface sobre, lisible et responsive.', 'status' => 'in_progress', 'priority' => 'medium', 'due_date' => $today->copy()->addDays(3), 'assigned_to' => $lead->id],
            ['title' => 'Ajouter la création rapide d’une nouvelle tâche', 'description' => 'Formulaire accessible avec priorité, échéance et assignation.', 'status' => 'todo', 'priority' => 'high', 'due_date' => $today->copy()->addDays(4), 'assigned_to' => $teammate->id],
            ['title' => 'Vérifier les cas limites et messages de validation', 'description' => 'Tester les champs requis et les erreurs utilisateur.', 'status' => 'todo', 'priority' => 'low', 'due_date' => $today->copy()->addDays(6), 'assigned_to' => null],
        ];

        foreach ($sampleTasks as $item) {
            Task::create([
                'project_id' => $project->id,
                'assigned_to' => $item['assigned_to'],
                'title' => $item['title'],
                'description' => $item['description'],
                'status' => $item['status'],
                'priority' => $item['priority'],
                'due_date' => $item['due_date'],
            ]);
        }
    }
}