<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Task Management</title>
    <link rel="stylesheet" href="{{ asset('css/tasks.css') }}">
    <script src="{{ asset('js/tasks.js') }}" defer></script>
</head>
<body>
<header class="topbar">
    <a href="{{ route('tasks.index') }}" class="brand">
        <span class="brand-mark">✓</span> Task Management
    </a>
    <span class="local-label">Your work, in order.</span>
</header>

<main>
    <div class="heading">
        <div>
            <p class="eyebrow">YOUR WORKSPACE</p>
            <h1>A little order.<br>A clearer day.</h1>
            <p class="intro">Keep your projects focused and your next task at the top.</p>
        </div>
        <span class="count">
            <strong>{{ $tasks->count() }}</strong>
            {{ Str::plural('task', $tasks->count()) }} in this project
        </span>
    </div>

    @if (session('status'))
        <div class="notice" role="status">{{ session('status') }}</div>
    @endif

    <section class="workspace" aria-label="Project tasks">
        <aside>
            <p class="eyebrow">PROJECTS</p>
            <h2>Choose your focus</h2>

            <form method="get" action="{{ route('tasks.index') }}">
                <label for="project">Current project</label>
                <select id="project" name="project" @disabled($projects->isEmpty())>
                    @forelse ($projects as $option)
                        <option value="{{ $option->id }}" @selected($project?->id === $option->id)>
                            {{ $option->name }}
                        </option>
                    @empty
                        <option>Create a project to begin</option>
                    @endforelse
                </select>
                @if ($projects->isNotEmpty())
                    <button type="submit" class="secondary full">View project</button>
                @endif
            </form>

            <div class="divider"></div>

            <form method="post" action="{{ route('projects.store') }}">
                @csrf
                <label for="project-name">New project</label>
                <input id="project-name" name="name" placeholder="e.g. Website launch"
                    value="{{ $errors->project->any() ? old('name') : '' }}" maxlength="255" required>
                @error('name', 'project')
                    <p class="field-error" role="alert">{{ $message }}</p>
                @enderror
                <button class="secondary full" type="submit">+ Create project</button>
            </form>

            <p class="aside-note">Each project has its own task list and priority order.</p>
        </aside>

        <div class="task-panel">
            <div class="panel-heading">
                <div>
                    <p class="eyebrow">TASK LIST</p>
                    <h2>{{ $project?->name ?? 'Start with a project' }}</h2>
                </div>
                <span class="badge">Priority order</span>
            </div>

            @if ($project)
                {{-- New tasks are added to the selected project. --}}
                <form class="add-task" method="post" action="{{ route('tasks.store', $project) }}">
                    @csrf
                    <label class="sr-only" for="task-name">Task name</label>
                    <input id="task-name" name="name" placeholder="What needs to get done?"
                        value="{{ $errors->createTask->any() ? old('name') : '' }}" maxlength="255" required>
                    <button type="submit">+ Add task</button>
                </form>
                @error('name', 'createTask')
                    <p class="field-error" role="alert">{{ $message }}</p>
                @enderror

                <p class="hint">Drag tasks to set priorities, or use Move up and Move down. The top task is priority #1.</p>
                <p id="order-status" class="order-status" role="status" aria-live="polite"></p>

                <ol id="task-list" data-reorder-url="{{ route('tasks.reorder', $project) }}">
                    @foreach ($tasks as $task)
                        <li class="task" data-id="{{ $task->id }}" draggable="true">
                            <span class="grip" aria-hidden="true">⠿</span>
                            <span class="priority">#{{ $task->priority }}</span>

                            <div class="task-content">
                                <h3>{{ $task->name }}</h3>
                                <p>Created {{ $task->created_at->format('d M Y, H:i') }}</p>

                                {{-- Edit in place: no separate page is needed. --}}
                                <details @if ($errors->getBag('edit'.$task->id)->any()) open @endif>
                                    <summary>Edit task</summary>
                                    <form method="post" action="{{ route('tasks.update', $task) }}" class="edit-form">
                                        @csrf
                                        @method('PATCH')
                                        <label class="sr-only" for="edit-{{ $task->id }}">Task name</label>
                                        <input id="edit-{{ $task->id }}" name="name"
                                            value="{{ $errors->getBag('edit'.$task->id)->any() ? old('name') : $task->name }}"
                                            maxlength="255" required>
                                        <button type="submit">Save</button>
                                    </form>
                                    @error('name', 'edit'.$task->id)
                                        <p class="field-error" role="alert">{{ $message }}</p>
                                    @enderror
                                </details>
                            </div>

                            <div class="task-actions">
                                <button type="button" class="small secondary" data-move="up"
                                    aria-label="Move {{ $task->name }} up">Move up</button>
                                <button type="button" class="small secondary" data-move="down"
                                    aria-label="Move {{ $task->name }} down">Move down</button>
                                <form method="post" action="{{ route('tasks.destroy', $task) }}" data-delete>
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="small delete">Delete</button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ol>
            @endif

            @if ($tasks->isEmpty())
                <div class="empty">
                    <span class="empty-icon" aria-hidden="true">✓</span>
                    <h3>{{ $project ? 'Room for your next idea.' : 'A fresh start.' }}</h3>
                    <p>{{ $project ? 'Add a task above. Your priorities will fall into place here.' : 'Create your first project on the left, then add your tasks.' }}</p>
                </div>
            @endif
        </div>
    </section>

    <footer>Small steps. Steady progress.</footer>
</main>
</body>
</html>
