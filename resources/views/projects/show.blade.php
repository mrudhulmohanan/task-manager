@extends('layouts.app')

@section('title', $project->name)

@section('content')

    <div class="d-flex justify-content-between align-items-start gap-3 mb-4">
        <div class="flex-grow-1 text-break" style="min-width: 0;">
            <h4>{{ $project->name }}</h4>
            <p class="text-muted mb-0">
                {{ $project->description ?? 'No description available.' }}
            </p>
        </div>

        <div class="d-flex gap-2 flex-shrink-0">
            @can('update', $project)
                <a href="{{ route('projects.edit', $project) }}" class="btn btn-warning">
                    Edit Project
                </a>
            @endcan

            <a href="{{ route('projects.index') }}" class="btn btn-secondary">
                Back
            </a>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">

            <div class="row">
                <div class="col-md-6">
                    <strong>Owner:</strong>
                    {{ $project->owner->name }}
                </div>

                <div class="col-md-6">
                    <strong>Deadline:</strong>
                    {{ $project->deadline?->format('d M Y') ?? 'Not set' }}
                </div>
            </div>

        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Project Tasks</h4>

        <div>
            <a href="{{ route('projects.tasks.index', $project) }}" class="btn btn-outline-primary">
                View All Tasks
            </a>

            <a href="{{ route('projects.tasks.create', $project) }}" class="btn btn-primary">
                + Add Task
            </a>
        </div>

        <span class="badge bg-primary">
            {{ $project->tasks_count }} Total Tasks
        </span>
    </div>

    <form method="GET" action="{{ route('projects.show', $project) }}" class="mb-3">

        <div class="row">
            <div class="col-md-4">

                <select name="status" class="form-select">
                    <option value="">All Statuses</option>

                    <option value="todo" {{ request('status') === 'todo' ? 'selected' : '' }}>
                        To Do
                    </option>

                    <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>
                        In Progress
                    </option>

                    <option value="done" {{ request('status') === 'done' ? 'selected' : '' }}>
                        Done
                    </option>
                </select>

            </div>

            <div class="col-md-2">
                <button class="btn btn-primary w-100">
                    Filter
                </button>
            </div>

            <div class="col-md-2">
                <a href="{{ route('projects.show', $project) }}" class="btn btn-secondary w-100">
                    Reset
                </a>
            </div>
        </div>

    </form>

    <div class="card shadow-sm">
        <div class="card-body">

            @if ($tasks->isEmpty())

                <p class="text-center text-muted py-4 mb-0">
                    No tasks found.
                </p>
            @else
                <div class="table-responsive">
                    <table class="table table-hover">

                        <thead>
                            <tr>
                                <th>Task</th>
                                <th>Assignee</th>
                                <th>Status</th>
                                <th>Priority</th>
                                <th>Due Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($tasks as $task)
                                <tr>
                                    <td>{{ $task->title }}</td>

                                    <td>
                                        {{ $task->assignee?->name ?? 'Unassigned' }}
                                    </td>

                                    <td>
                                        {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                    </td>

                                    <td>
                                        {{ ucfirst($task->priority) }}
                                    </td>

                                    <td>
                                        {{ $task->due_date?->format('d M Y') ?? 'Not set' }}
                                    </td>
                                    <td>
                                        <a href="{{ route('projects.tasks.show', [$project, $task]) }}"
                                            class="btn btn-sm btn-info text-white">
                                            View
                                        </a>
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>

                    </table>
                </div>

                {{ $tasks->links('pagination::bootstrap-5') }}

            @endif

        </div>
    </div>

@endsection
