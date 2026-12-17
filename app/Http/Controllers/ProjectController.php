<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        $projects = Project::query()
            ->with(['owner'])
            ->withCount([
                'tasks',
                'tasks as todo_count' => fn ($q) => $q->where('status', 'todo'),
                'tasks as in_progress_count' => fn ($q) => $q->where('status', 'in_progress'),
                'tasks as done_count' => fn ($q) => $q->where('status', 'done'),
            ])
            ->latest()
            ->get();

        return view('projects.index', [
            'projects' => $projects,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $project = Project::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'owner_id' => $request->user()->id,
        ]);

        return redirect()
            ->route('projects.show', $project)
            ->with('status', 'Projet créé avec succès.');
    }

    public function show(Request $request, Project $project): View
    {
        $activeTab = $request->query('tab', 'kanban');
        if (! in_array($activeTab, ['kanban', 'analytics'], true)) {
            $activeTab = 'kanban';
        }

        $tasksQuery = $project->tasks()->with('assignee');

        if ($request->filled('priority') && in_array($request->query('priority'), ['low', 'medium', 'high'], true)) {
            $tasksQuery->where('priority', $request->query('priority'));
        }

        if ($request->filled('assignee')) {
            $tasksQuery->where('assigned_to', $request->query('assignee'));
        }

        $filteredTasks = $tasksQuery->orderByDesc('id')->get();

        $columns = [
            'todo' => [
                'label' => 'À faire',
                'tasks' => $filteredTasks->where('status', 'todo')->values(),
            ],
            'in_progress' => [
                'label' => 'En cours',
                'tasks' => $filteredTasks->where('status', 'in_progress')->values(),
            ],
            'done' => [
                'label' => 'Terminé',
                'tasks' => $filteredTasks->where('status', 'done')->values(),
            ],
        ];

        // Statistiques globales du projet (non tronquées par le filtre)
        $allTasks = $project->tasks()->get();
        $totalCount = $allTasks->count();
        $doneCount = $allTasks->where('status', 'done')->count();
        $inProgressCount = $allTasks->where('status', 'in_progress')->count();
        $todoCount = $allTasks->where('status', 'todo')->count();

        $today = Carbon::today();
        $overdueCount = $allTasks->filter(function (Task $task) use ($today) {
            return $task->status !== 'done'
                && $task->due_date !== null
                && $task->due_date->lt($today);
        })->count();

        $completionRate = $totalCount > 0 ? (int) round(($doneCount / $totalCount) * 100) : 0;

        $priorityBreakdown = [
            'high' => $allTasks->where('priority', 'high')->count(),
            'medium' => $allTasks->where('priority', 'medium')->count(),
            'low' => $allTasks->where('priority', 'low')->count(),
        ];

        // Évolution cumulée des tâches terminées sur les 7 derniers jours
        $trendLabels = [];
        $trendCompleted = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = $today->copy()->subDays($i);
            $trendLabels[] = $day->translatedFormat('d M');
            $trendCompleted[] = $allTasks->filter(function (Task $task) use ($day) {
                return $task->status === 'done'
                    && $task->updated_at !== null
                    && $task->updated_at->toDateString() <= $day->toDateString();
            })->count();
        }

        $members = User::orderBy('name')->get();
        $allProjects = Project::orderBy('name')->get();

        return view('projects.show', [
            'project' => $project,
            'allProjects' => $allProjects,
            'activeTab' => $activeTab,
            'columns' => $columns,
            'members' => $members,
            'filters' => [
                'priority' => $request->query('priority', ''),
                'assignee' => $request->query('assignee', ''),
            ],
            'stats' => [
                'total' => $totalCount,
                'done' => $doneCount,
                'in_progress' => $inProgressCount,
                'todo' => $todoCount,
                'overdue' => $overdueCount,
                'completion_rate' => $completionRate,
                'priorities' => $priorityBreakdown,
                'trend_labels' => $trendLabels,
                'trend_completed' => $trendCompleted,
            ],
        ]);
    }
}