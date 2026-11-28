<?php

namespace Tests\Feature;

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_workspace_loads_without_projects(): void
    {
        $this->get('/')->assertOk()->assertSee('Create your first project');
    }

    public function test_project_creation_and_task_lifecycle(): void
    {
        $this->post('/projects', ['name' => 'Website'])->assertRedirect();
        $project = Project::firstOrFail();
        $this->post("/projects/{$project->id}/tasks", ['name' => 'Write brief'])->assertRedirect();
        $this->post("/projects/{$project->id}/tasks", ['name' => 'Design page'])->assertRedirect();
        $task = $project->tasks()->firstOrFail();
        $this->patch("/tasks/{$task->id}", ['name' => 'Updated brief'])->assertRedirect();
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'name' => 'Updated brief', 'priority' => 1]);
        $this->delete("/tasks/{$task->id}")->assertRedirect();
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
        $this->assertSame(1, $project->tasks()->firstOrFail()->priority);
    }

    public function test_reordering_persists_and_is_scoped_to_a_project(): void
    {
        $project = Project::create(['name' => 'First']);
        $other = Project::create(['name' => 'Second']);
        $a = $project->tasks()->create(['name' => 'A', 'priority' => 1]);
        $b = $project->tasks()->create(['name' => 'B', 'priority' => 2]);
        $c = $other->tasks()->create(['name' => 'Private to second', 'priority' => 1]);
        $url = "/projects/{$project->id}/order";
        $this->patchJson($url, ['ids' => [$b->id, $a->id]])->assertOk();
        $this->assertSame([$b->id, $a->id], $project->tasks()->pluck('id')->all());
        $this->patchJson($url, ['ids' => [$c->id, $a->id]])->assertUnprocessable();
        $this->patchJson($url, ['ids' => [$a->id]])->assertUnprocessable();
        $this->patchJson($url, ['ids' => [$a->id, $a->id]])->assertUnprocessable();
        $this->assertSame([$b->id, $a->id], $project->tasks()->pluck('id')->all());
        $this->get('/?project='.$project->id)->assertOk()->assertSee('A')->assertDontSee('Private to second');
    }

    public function test_blank_and_overlong_task_names_are_rejected(): void
    {
        $project = Project::create(['name' => 'Website']);
        $this->post("/projects/{$project->id}/tasks", ['name' => '   '])->assertSessionHasErrors('name', errorBag: 'createTask');
        $this->post("/projects/{$project->id}/tasks", ['name' => str_repeat('x', 256)])->assertSessionHasErrors('name', errorBag: 'createTask');
        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_failed_inline_edit_keeps_the_task_and_reopens_its_form(): void
    {
        $project = Project::create(['name' => 'Website']);
        $task = $project->tasks()->create(['name' => 'Original', 'priority' => 1]);
        $page = '/?project='.$project->id;

        $this->followingRedirects()->from($page)
            ->patch('/tasks/'.$task->id, ['name' => '   '])
            ->assertOk()->assertSee('The name field is required.')
            ->assertSee('<details  open ', false);
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'name' => 'Original', 'priority' => 1]);
    }
}
