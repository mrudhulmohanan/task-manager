@extends('layouts.app')

@section('title', 'Task Details')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h4>{{ $task->title }}</h4>
            <p class="text-muted mb-0">
                Project: {{ $project->name }}
            </p>
        </div>

        @if (request('from') === 'my-tasks' || ($task->assigned_to === auth()->id() && $task->project->user_id !== auth()->id()))
            <a href="{{ route('tasks.my-tasks') }}" class="btn btn-secondary">
                Back to My Tasks
            </a>
        @else
            <a href="{{ route('projects.tasks.index', $task->project_id) }}" class="btn btn-secondary">
                Back to Tasks
            </a>
        @endif

    </div>

    <div class="row">

        <div class="col-md-8">

            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    Task Information
                </div>

                <div class="card-body">

                    <p>
                        <strong>Description:</strong><br>
                        {{ $task->description ?? 'No description available.' }}
                    </p>

                    <p>
                        <strong>Assigned To:</strong>
                        {{ $task->assignee?->name ?? 'Unassigned' }}
                    </p>

                    <p>
                        <strong>Priority:</strong>
                        {{ ucfirst($task->priority) }}
                    </p>

                    <p>
                        <strong>Due Date:</strong>
                        {{ $task->due_date?->format('d M Y') ?? 'Not set' }}
                    </p>

                    <p>
                        <strong>Tags:</strong><br>

                        @forelse($task->tags as $tag)
                            <span class="badge bg-secondary">
                                {{ $tag->name }}
                            </span>
                        @empty
                            No tags assigned.
                        @endforelse
                    </p>

                    <p>
                        <strong>Status:</strong>
                        {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                    </p>

                </div>
            </div>

            @can('changeStatus', $task)
                <div class="card shadow-sm mb-4">

                    <div class="card-header">
                        Update Task Status
                    </div>

                    <div class="card-body">

                        <form method="POST" action="{{ route('projects.tasks.status', [$project, $task]) }}">

                            @csrf
                            @method('PATCH')

                            <div class="mb-3">

                                <select name="status" class="form-select">

                                    <option value="todo" {{ $task->status === 'todo' ? 'selected' : '' }}>
                                        To Do
                                    </option>

                                    <option value="in_progress" {{ $task->status === 'in_progress' ? 'selected' : '' }}>
                                        In Progress
                                    </option>

                                    <option value="done" {{ $task->status === 'done' ? 'selected' : '' }}>
                                        Done
                                    </option>

                                </select>

                                @error('status')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror

                            </div>

                            <button type="submit" class="btn btn-primary">
                                Update Status
                            </button>

                        </form>

                    </div>

                </div>
            @endcan

        </div>

        <div class="col-md-4">

            <div class="card shadow-sm">

                <div class="card-header">
                    Actions
                </div>

                <div class="card-body">

                    @can('update', $task)
                        <a href="{{ route('projects.tasks.edit', [$project, $task]) }}" class="btn btn-warning w-100 mb-2">
                            Edit Task
                        </a>
                    @endcan

                    @can('delete', $task)
                        <form method="POST" action="{{ route('projects.tasks.destroy', [$project, $task]) }}"
                            onsubmit="return confirm('Are you sure you want to delete this task?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger w-100">
                                Delete Task
                            </button>

                        </form>
                    @endcan

                    @cannot('update', $task)
                        <p class="text-muted mb-0">
                            You can view this task and update its status only.
                        </p>
                    @endcannot

                </div>

            </div>

        </div>

    </div>

@endsection
