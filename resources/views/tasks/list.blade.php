@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>My Assigned Tasks</h3>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('tasks.my-tasks') }}">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Search</label>
                        <input type="text" name="search" class="form-control" placeholder="Search task title"
                            value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All statuses</option>
                            <option value="todo" @selected(request('status') === 'todo')>
                                To Do
                            </option>
                            <option value="in_progress" @selected(request('status') === 'in_progress')>
                                In Progress
                            </option>
                            <option value="done" @selected(request('status') === 'done')>
                                Done
                            </option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Priority</label>
                        <select name="priority" class="form-select">
                            <option value="">All priorities</option>
                            <option value="low" @selected(request('priority') === 'low')>
                                Low
                            </option>
                            <option value="medium" @selected(request('priority') === 'medium')>
                                Medium
                            </option>
                            <option value="high" @selected(request('priority') === 'high')>
                                High
                            </option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button class="btn btn-primary w-100">Filter</button>
                    </div>
                </div>

                <div class="mt-2">
                    <a href="{{ route('tasks.my-tasks') }}" class="btn btn-sm btn-link">
                        Clear filters
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>Task</th>
                            <th>Project</th>
                            <th>Status</th>
                            <th>Priority</th>
                            <th>Due Date</th>
                            <th>Tags</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($tasks as $task)
                            <tr>
                                <td>{{ $task->title }}</td>
                                <td>{{ $task->project->name }}</td>
                                <td>{{ ucfirst(str_replace('_', ' ', $task->status)) }}</td>
                                <td>{{ ucfirst($task->priority) }}</td>
                                <td>
                                    {{ $task->due_date?->format('d M Y') ?? '-' }}
                                </td>
                                <td>
                                    @forelse($task->tags as $tag)
                                        <span class="badge bg-secondary">
                                            {{ $tag->name }}
                                        </span>
                                    @empty
                                        -
                                    @endforelse
                                </td>
                                <td>
                                    <a href="{{ route('projects.tasks.show', [$task->project, $task]) }}"
                                        class="btn btn-sm btn-primary">
                                        View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">
                                    No assigned tasks found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $tasks->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection
