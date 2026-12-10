@extends('layouts.app')

@section('title', 'My Projects')

@section('content')
    <style>
        .proj-hero {
            background: #1e2a5a;
            color: #fff;
            border-radius: 1rem;
        }

        .proj-card {
            border: 1px solid #e5e7eb;
            border-radius: .75rem;
            overflow: hidden;
        }

        .proj-table th {
            background: #f3f4f8;
            color: #4b5563;
            font-weight: 600;
        }

        .proj-table th,
        .proj-table td {
            padding: 1rem 1.25rem;
        }

        .proj-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .proj-progress {
            height: .5rem;
            min-width: 9rem;
        }

        .proj-progress .progress-bar {
            background: #0f766e;
        }
    </style>

    <div class="proj-hero d-flex flex-wrap justify-content-between align-items-center gap-3 p-4 mb-4">
        <div>
            <h3 class="fw-bold mb-1">My Projects</h4>
            <p class="mb-0 opacity-75">Manage your projects and tasks.</p>
        </div>

        <a href="{{ route('projects.create') }}" class="btn btn-light fw-semibold">
            + Create Project
        </a>
    </div>

    <div class="card proj-card shadow-sm">
        @if ($projects->isEmpty())
            <div class="text-center py-5 px-3">
                <h5>No projects yet</h5>
                <p class="text-muted">Create your first project to start adding tasks.</p>
                <a href="{{ route('projects.create') }}" class="btn btn-primary">Create Project</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 proj-table">
                    <thead>
                        <tr>
                            <th>Project name</th>
                            <th>Deadline</th>
                            <th>Progress</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($projects as $project)
                            @php
                                $percent = $project->tasks_count
                                    ? round(($project->done_tasks_count / $project->tasks_count) * 100)
                                    : 0;
                            @endphp

                            <tr>
                                <td>
                                    <a href="{{ route('projects.show', $project) }}"
                                        class="fw-semibold text-decoration-none text-dark">
                                        {{ $project->name }}
                                    </a>
                                </td>

                                <td class="text-nowrap">
                                    {{ $project->deadline?->format('d M Y') ?? 'Not set' }}
                                </td>

                                <td>
                                    <div class="progress proj-progress mb-1" role="progressbar"
                                        aria-label="Progress of {{ $project->name }}" aria-valuenow="{{ $percent }}"
                                        aria-valuemin="0" aria-valuemax="100">
                                        <div class="progress-bar" style="width: {{ $percent }}%"></div>
                                    </div>
                                    <small class="text-muted">
                                        {{ $project->done_tasks_count }} of {{ $project->tasks_count }} tasks done
                                    </small>
                                </td>

                                <td class="text-end text-nowrap">
                                    <a href="{{ route('projects.show', $project) }}"
                                        class="btn btn-sm btn-outline-primary">View</a>

                                    <a href="{{ route('projects.edit', $project) }}"
                                        class="btn btn-sm btn-outline-secondary">Edit</a>

                                    <form action="{{ route('projects.destroy', $project) }}" method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Are you sure you want to delete this project and its tasks?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="mt-3">
        {{ $projects->links('pagination::bootstrap-5') }}
    </div>
@endsection
