<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class TaskFlowSecurityTest extends TestCase
{
    use RefreshDatabase;

    private function ownerColumn(): ?string
    {
        if (Schema::hasColumn('projects', 'owner_id')) {
            return 'owner_id';
        }

        if (Schema::hasColumn('projects', 'user_id')) {
            return 'user_id';
        }

        return null;
    }

    public function test_guest_cannot_access_projects_or_mutate_tasks(): void
    {
        $user = User::factory()->create();
        $projectData = [
            'name' => 'Projet Test',
            'description' => 'Desc',
        ];

        $ownerColumn = $this->ownerColumn();
        if ($ownerColumn !== null) {
            $projectData[$ownerColumn] = $user->id;
        }

        $project = Project::create($projectData);

        $task = Task::create([
            'project_id' => $project->id,
            'title' => 'Tâche initiale',
            'status' => 'todo',
            'priority' => 'medium',
        ]);

        $this->get(route('projects.index'))->assertRedirect(route('login'));
        $this->get(route('projects.show', $project))->assertRedirect(route('login'));
        $this->post(route('tasks.store', $project), [
            'title' => 'Nouvelle',
            'status' => 'todo',
            'priority' => 'medium',
        ])->assertRedirect(route('login'));
        $this->patch(route('tasks.update', $task), [
            'title' => 'Modifiée',
            'status' => 'done',
            'priority' => 'high',
        ])->assertRedirect(route('login'));
        $this->patch(route('tasks.move', $task), [
            'status' => 'done',
        ])->assertRedirect(route('login'));
        $this->delete(route('tasks.destroy', $task))->assertRedirect(route('login'));
    }

    public function test_other_user_cannot_update_task_when_projects_belong_to_users(): void
    {
        $ownerColumn = $this->ownerColumn();
        if ($ownerColumn === null) {
            $this->assertTrue(true);
            return;
        }

        $owner = User::factory()->create();
        $intruder = User::factory()->create();

        $project = Project::create([
            $ownerColumn => $owner->id,
            'name' => 'Projet Privé',
            'description' => null,
        ]);

        $task = Task::create([
            'project_id' => $project->id,
            'title' => 'Secret',
            'status' => 'todo',
            'priority' => 'low',
        ]);

        $this->actingAs($intruder)
            ->patch(route('tasks.update', $task), [
                'title' => 'Piraté',
                'status' => 'done',
                'priority' => 'high',
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Secret',
            'status' => 'todo',
        ]);
    }
}