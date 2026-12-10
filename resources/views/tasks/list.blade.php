@extends('layouts.app')

@section('title', 'My Assigned Tasks')

@section('content')
    <style>
        .my-hero {
            background: #1e2a5a;
            color: #fff;
            border-radius: 1rem;
        }

        .my-card {
            border: 1px solid #e5e7eb;
            border-radius: .75rem;
            overflow: hidden;
        }

        .my-table th {
            background: #f3f4f8;
            color: #4b5563;
            font-weight: 600;
            white-space: nowrap;
        }

        .my-table th,
        .my-table td {
            padding: 1rem;
        }

        .my-table tbody tr:last-child td {
            border-bottom: 0;
        }
    </style>

    <div class="my-hero p-4 mb-4">
        <h3 class="fw-bold mb-1">My Assigned Tasks</h4>
        <p class="mb-0 opacity-75">Search and filter the work assigned to you.</p>
    </div>

    <div class="card my-card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('tasks.my-tasks') }}" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="search" class="form-label">Search</label>
                    <input type="text" id="search" name="search" class="form-control" placeholder="Search task title"
                        value="{{ request('search') }}">
                </div>

                <div class="col-md-3">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">All statuses</option>
                        @foreach (['todo' => 'To Do', 'in_progress' => 'In Progress', 'done' => 'Done'] as $value => $label)
                            <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="priority" class="form-label">Priority</label>
                    <select id="priority" name="priority" class="form-select">
                        <option value="">All priorities</option>
                        @foreach (['low' => 'Low', 'medium' => 'Medium', 'high' => 'High'] as $value => $label)
                            <option value="{{ $value }}" @selected(request('priority') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">Filter</button>
                    <a href="{{ route('tasks.my-tasks') }}" class="btn btn-outline-secondary">Clear</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card my-card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 my-table">
                <thead>
                    <tr>
                        <th>Task</th>
                        <th>Project</th>
                        <th>Status</th>
                        <th>Priority</th>
                        <th>Due date</th>
                        <th>Tags</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($tasks as $task)
                        @php
                            $statusClass = match ($task->status) {
                                'done' => 'text-bg-success',
                                'in_progress' => 'text-bg-primary',
                                default => 'text-bg-secondary',
                            };

                            $priorityClass = match ($task->priority) {
                                'high' => 'text-bg-danger',
                                'medium' => 'text-bg-warning',
                                default => 'text-bg-light border',
                            };

                            $overdue = $task->status !== 'done' && $task->due_date && $task->due_date->lt(today());
                        @endphp

                        <tr>
                            <td class="fw-semibold">{{ $task->title }}</td>
                            <td>{{ $task->project?->name ?? '-' }}</td>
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
                            <td class="text-nowrap {{ $overdue ? 'text-danger fw-semibold' : '' }}">
                                {{ $task->due_date?->format('d M Y') ?? '-' }}
                                @if ($overdue)
                                    <small class="d-block">Overdue</small>
                                @endif
                            </td>
                            <td>
                                @forelse ($task->tags as $tag)
                                    <span class="badge text-bg-light border">{{ $tag->name }}</span>
                                @empty
                                    <span class="text-muted">-</span>
                                @endforelse
                            </td>
                            <td class="text-end">
                                <a href="{{ route('projects.tasks.show', [
                                    'project' => $task->project_id,
                                    'task' => $task->id,
                                    'from' => 'my-tasks',
                                ]) }}"
                                    class="btn btn-sm btn-outline-primary">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                No assigned tasks found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $tasks->withQueryString()->links('pagination::bootstrap-5') }}
    </div>
@endsection
