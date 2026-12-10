@extends('layouts.app')

@section('title', 'Project Tasks')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3>Project Tasks</h3>
            <p class="text-muted mb-0">
                Project: {{ $project->name }}
            </p>
        </div>

        <div>
            <a href="{{ route('projects.tasks.create', $project) }}" class="btn btn-primary">
                + Create Task
            </a>

            <a href="{{ route('projects.show', $project) }}" class="btn btn-secondary">
                Back
            </a>
        </div>

    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            @if ($tasks->isEmpty())

                <p class="text-center text-muted py-4">
                    No tasks available.
                </p>
            @else
                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Assigned To</th>
                                <th>Status</th>
                                <th>Priority</th>
                                <th>Tags</th>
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
                                        @foreach ($task->tags as $tag)
                                            <span class="badge bg-secondary">
                                                {{ $tag->name }}
                                            </span>
                                        @endforeach
                                    </td>

                                    <td>
                                        <a href="{{ route('projects.tasks.show', [$project, $task]) }}"
                                            class="btn btn-sm btn-info text-white">
                                            View
                                        </a>

                                        @can('update', $task)
                                            <a href="{{ route('projects.tasks.edit', [$project, $task]) }}"
                                                class="btn btn-sm btn-warning">
                                                Edit
                                            </a>
                                        @endcan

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
