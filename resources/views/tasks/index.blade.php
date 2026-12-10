@extends('layouts.app')

@section('title', 'Project Tasks')

@section('content')
    <style>
        .task-hero { background: #1e2a5a; color: #fff; border-radius: 1rem; }
        .task-card { border: 1px solid #e5e7eb; border-radius: .75rem; overflow: hidden; }
        .task-table th { background: #f3f4f8; color: #4b5563; font-weight: 600; }
        .task-table th, .task-table td { padding: 1rem 1.25rem; }
        .task-table tbody tr:last-child td { border-bottom: 0; }
    </style>

    <div class="task-hero d-flex flex-wrap justify-content-between align-items-center gap-3 p-4 mb-4">
        <div class="text-break" style="min-width: 0;">
            <h3 class="fw-bold mb-1">Project Tasks</h4>
            <p class="mb-0 opacity-75">{{ $project->name }}</p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('projects.tasks.create', $project) }}" class="btn btn-light fw-semibold">
                + Create Task
            </a>
            <a href="{{ route('projects.show', $project) }}" class="btn btn-outline-light">Back</a>
        </div>
    </div>

    <div class="card task-card shadow-sm">
        @if ($tasks->isEmpty())
            <div class="text-center py-5 px-3">
                <h5>No tasks yet</h5>
                <p class="text-muted mb-0">Create a task to get this project moving.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 task-table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Assigned to</th>
                            <th>Status</th>
                            <th>Priority</th>
                            <th>Tags</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($tasks as $task)
                            @php
                                $statusClass = match ($task->status) {
                                    'done', 'completed' => 'text-bg-success',
                                    'in_progress' => 'text-bg-primary',
                                    default => 'text-bg-secondary',
                                };

                                $priorityClass = match ($task->priority) {
                                    'high' => 'text-bg-danger',
                                    'medium' => 'text-bg-warning',
                                    default => 'text-bg-light border',
                                };
                            @endphp

                            <tr>
                                <td class="fw-semibold">{{ $task->title }}</td>
                                <td>{{ $task->assignee?->name ?? 'Unassigned' }}</td>
                                <td>
                                    <span class="badge rounded-pill {{ $statusClass }}">
                                        {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge rounded-pill {{ $priorityClass }}">
                                        {{ ucfirst($task->priority) }}
                                    </span>
                                </td>
                                <td>
                                    @forelse ($task->tags as $tag)
                                        <span class="badge text-bg-light border">{{ $tag->name }}</span>
                                    @empty
                                        <span class="text-muted small">None</span>
                                    @endforelse
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('projects.tasks.show', [$project, $task]) }}"
                                        class="btn btn-sm btn-outline-primary">View</a>

                                    @can('update', $task)
                                        <a href="{{ route('projects.tasks.edit', [$project, $task]) }}"
                                            class="btn btn-sm btn-outline-secondary">Edit</a>
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="mt-3">
        {{ $tasks->links('pagination::bootstrap-5') }}
    </div>
@endsection
