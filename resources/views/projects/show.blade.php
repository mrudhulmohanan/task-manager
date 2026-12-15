@extends('layouts.app')
@section('content')
    <div class="">
        <div class="card">
            <div class="card-header d-flex align-items-center w-100">
                <h4>Project Details</h4>

                <div class="ms-auto d-flex align-items-center gap-2">
                    <a href="{{ url()->previous() }}" class="btn btn-secondary btn-sm">Back</a>
                </div>
            </div>
            <div class="card-body">
                <table>
                    <tbody>
                        <tr>
                            <th class="">
                                Name:
                            </th>
                            <td>{{ $project->name }}</td>
                        </tr>
                        <tr>
                            <th>
                                Description:
                            </th>
                            <td>
                                {{ $project->description ?? 'No description available.' }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                Owner:
                            </th>
                            <td>
                                {{ $project->owner->name }}
                            </td>
                        </tr>

                        <tr>
                            <th>
                                Deadline:
                            </th>
                            <td>
                                {{ $project->deadline?->format('d M Y') ?? 'Not set' }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="p-2 card">
            <div class="card-header d-flex align-items-center w-100">
                <h4 class="mb-0">Tasks</h4>

                <div class="ms-auto d-flex align-items-center gap-2">
                    <span class="fw-bold">Total: {{ $tasks->total() }}</span>
                    <a href="{{ route('projects.tasks.create', $project) }}" class="btn btn-primary btn-sm">Create Task</a>
                </div>
            </div>

            <form method="GET" action="{{ route('projects.show', $project) }}" class="d-flex gap-2 my-3">
                <label for="status">Status</label>
                <select name="status" class="form-select form-select-sm w-auto">
                    <option value="">All</option>
                    @foreach ($status as $key => $value)
                        <option value="{{ $key }}" @selected(request('status') === $key)>{{ $value }}</option>
                    @endforeach
                </select>

                <button type="submit" class="btn btn-primary btn-sm">Search</button>
                <a href="{{ route('projects.show', $project) }}" class="btn btn-secondary btn-sm">Reset</a>
            </form>

            <div class="table-responsive row overflow-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Task</th>
                            <th>Assigned To</th>
                            <th>Status</th>
                            <th>Priority</th>
                            <th>Due Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tasks as $task)
                            <tr>
                                <td>{{ $task->id }}</td>
                                <td>{{ $task->title }}</td>
                                <td>{{ $task->assignedTo?->name ?? 'Unassigned' }}</td>
                                <td>{{ ucfirst(str_replace('_', ' ', $task->status)) }}</td>
                                <td>{{ ucfirst($task->priority) }}</td>
                                <td>{{ $task->due_date?->format('d M Y') ?? 'Not set' }}</td>
                                <td>
                                    <a class="btn btn-sm btn-outline-primary"
                                        href="{{ route('projects.tasks.edit', [$project, $task]) }}">Edit</a>
                                    <a class="ps-2 btn btn-sm btn-outline-secondary"
                                        href="{{ route('projects.tasks.show', [$project, $task]) }}">View</a>
                                    <form action="{{ route('projects.tasks.destroy', [$project, $task]) }}" method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Are you sure you want to delete this project and its tasks?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">No tasks found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                {{ $tasks->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
@endsection
