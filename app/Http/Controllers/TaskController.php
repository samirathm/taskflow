<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    private function authorizeProjectOwner(Request $request, ?Project $project): void
    {
        if (! $project) {
            return;
        }

        $ownerId = $project->owner_id ?? $project->user_id ?? null;

        if ($ownerId !== null && (int) $ownerId !== (int) $request->user()->id) {
            abort(403);
        }
    }

    public function store(Request $request, Project $project): RedirectResponse
    {
        $this->authorizeProjectOwner($request, $project);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', 'in:todo,in_progress,done'],
            'priority' => ['required', 'in:low,medium,high'],
        ]);

        $project->tasks()->create($validated);

        return back()->with('status', 'Tâche ajoutée.');
    }

    public function update(Request $request, Task $task): RedirectResponse
    {
        $this->authorizeProjectOwner($request, $task->project);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', 'in:todo,in_progress,done'],
            'priority' => ['required', 'in:low,medium,high'],
        ]);

        $task->update($validated);

        return back()->with('status', 'Tâche mise à jour.');
    }

    public function move(Request $request, Task $task): RedirectResponse
    {
        $this->authorizeProjectOwner($request, $task->project);

        $validated = $request->validate([
            'status' => ['required', 'in:todo,in_progress,done'],
        ]);

        $task->update([
            'status' => $validated['status'],
        ]);

        return back()->with('status', 'Statut mis à jour.');
    }

    public function destroy(Request $request, Task $task): RedirectResponse
    {
        $this->authorizeProjectOwner($request, $task->project);

        $task->delete();

        return back()->with('status', 'Tâche supprimée.');
    }
}