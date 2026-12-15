@extends('layouts.app')
@section('content')
@section('title')
    {{ __('Projects') }}
@endsection
<div class="">
    <div class="card">
        <div class="card-header d-flex align-items-center w-100">
            <h4 class="mb-0">Projects</h4>

            <div class="ms-auto d-flex align-items-center gap-2">
                <span class="fw-bold">Total: {{ $projects->total() }}</span>
                <a class="btn btn-sm btn-primary" href="{{ route('projects.create') }}">Create</a>
            </div>
        </div>
        <div class="card-body">
            <div class="border rounded-3 overflow-auto">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Name</th>
                            <th scope="col">Total Tasks</th>
                            <th scope="col">Completed Tasks</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($projects as $project)
                            <tr>
                                <th scope="row">{{ $project->id }}</th>
                                <td>{{ $project->name }}</td>
                                <td>{{ $project->tasks->count() ?? 0 }}</td>
                                <td>{{ $project->done_tasks_count ?? 0 }}</td>
                                <td>
                                    <a class="btn btn-sm btn-outline-primary"
                                        href="{{ route('projects.edit', $project) }}">Edit</a>
                                    <a class="btn btn-sm btn-outline-secondary"
                                        href="{{ route('projects.show', $project) }}">View / Create Task</a>
                                    <form action="{{ route('projects.destroy', $project) }}" method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Are you sure you want to delete this project?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-3">
                    {{ $projects->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
