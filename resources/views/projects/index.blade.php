@extends('layouts.app')

@section('title', 'My Projects')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>My Projects</h3>
            <p class="text-muted mb-0">Manage your projects and tasks.</p>
        </div>

        <a href="{{ route('projects.create') }}" class="btn btn-primary">
            + Create Project
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            @if ($projects->isEmpty())
                <div class="text-center py-5">
                    <h5>No projects found</h5>
                    <p class="text-muted">Create your first project.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle">

                        <thead>
                            <tr>
                                <th>Project Name</th>
                                <th>Deadline</th>
                                <th>Total Tasks</th>
                                <th>Completed</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($projects as $project)
                                <tr>
                                    <td>
                                        <strong>{{ $project->name }}</strong>
                                    </td>

                                    <td>
                                        {{ $project->deadline?->format('d M Y') ?? 'Not set' }}
                                    </td>

                                    <td>
                                        <span class="badge bg-primary">
                                            {{ $project->tasks_count }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="badge bg-success">
                                            {{ $project->done_tasks_count }}
                                        </span>
                                    </td>

                                    <td>
                                        <a href="{{ route('projects.show', $project) }}"
                                            class="btn btn-sm btn-info text-white">
                                            View
                                        </a>

                                        <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-warning">
                                            Edit
                                        </a>

                                        <form action="{{ route('projects.destroy', $project) }}" method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Are you sure you want to delete this project and its tasks?')">

                                            @csrf
                                            @method('DELETE')

                                            <button class="btn btn-sm btn-danger">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

                <div class="mt-3">
                    {{ $projects->links('pagination::bootstrap-5') }}
                </div>

            @endif

        </div>
    </div>

@endsection
