<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        $projects = Project::orderBy('name')->get();
        $project = $projects->first();

        // The dropdown sends the selected project ID in the URL.
        if ($request->filled('project')) {
            $project = Project::findOrFail($request->integer('project'));
        }

        $tasks = collect();

        if ($project) {
            $tasks = $project->tasks()->get();
        }

        return view('tasks.index', [
            'projects' => $projects,
            'project' => $project,
            'tasks' => $tasks,
        ]);
    }

    public function store(Request $request, Project $project): RedirectResponse
    {
        $data = $request->validateWithBag('createTask', ['name' => ['required', 'string', 'max:255']]);

        DB::transaction(function () use ($project, $data) {
            // Lock this project so simultaneous additions cannot receive the same priority.
            Project::whereKey($project->id)->lockForUpdate()->firstOrFail();
            $nextPriority = ($project->tasks()->max('priority') ?? 0) + 1;

            $project->tasks()->create([
                'name' => $data['name'],
                'priority' => $nextPriority,
            ]);
        });

        return to_route('tasks.index', ['project' => $project->id])->with('status', 'Task added.');
    }

    public function update(Request $request, Task $task): RedirectResponse
    {
        $data = $request->validateWithBag('edit'.$task->id, ['name' => ['required', 'string', 'max:255']]);
        $task->update($data);

        return to_route('tasks.index', ['project' => $task->project_id])->with('status', 'Task updated.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        DB::transaction(function () use ($task) {
            Project::whereKey($task->project_id)->lockForUpdate()->firstOrFail();
            $task->delete();
            // Close the gap left by deletion: 1, 2, 3 ...
            $remainingTasks = $task->project->tasks()->get();

            foreach ($remainingTasks as $index => $remainingTask) {
                $remainingTask->update(['priority' => $index + 1]);
            }
        });

        return to_route('tasks.index', ['project' => $task->project_id])->with('status', 'Task deleted.');
    }

    public function reorder(Request $request, Project $project): JsonResponse
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'integer', 'distinct'],
        ]);

        DB::transaction(function () use ($project, $data) {
            Project::whereKey($project->id)->lockForUpdate()->firstOrFail();
            $tasks = $project->tasks()->get();
            $ids = array_map('intval', $data['ids']);
            $submittedIds = $ids;
            $projectTaskIds = $tasks->pluck('id')->all();
            sort($submittedIds);
            sort($projectTaskIds);

            // Require the entire project list to prevent cross-project or stale updates.
            if ($submittedIds !== $projectTaskIds) {
                throw ValidationException::withMessages(['ids' => 'The task list changed. Refresh the page and try again.']);
            }

            $byId = $tasks->keyBy('id');
            foreach ($ids as $index => $id) {
                $byId[$id]->update(['priority' => $index + 1]);
            }
        });

        return response()->json(['message' => 'Priority order saved.']);
    }
}
