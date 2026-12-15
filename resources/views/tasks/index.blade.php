@extends('layouts.app')
@section('content')
@section('title')
    {{ __('Tasks') }}
@endsection
<div class="">
    <div class="card">
        <div class="card-header d-flex align-items-center w-100">
            <h4 class="mb-0">Tasks</h4>

            <div class="ms-auto d-flex align-items-center gap-2">
                <span class="fw-bold">Total: {{ $tasks->total() }}</span>
            </div>
        </div>

        <div class="py-2 px-1">
            <form method="GET" action="{{ route('tasks.index') }}" class="mb-3">
                <div class="row">
                    <div class="col-md-3">
                        <label for="title" class="form-label">Title</label>
                        <input class="form-control" type="text" name="title" id="title"
                            value="{{ request('title') }}">
                    </div>
                    <div class="col-md-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-control" name="status" id="status">
                            <option value="">select status</option>
                            @foreach ($status as $key => $value)
                                <option @selected(request('status') == $key) value="{{ $key }}"> {{ $value }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="priority" class="form-label">Priority</label>
                        <select class="form-control" name="priority" id="priority">
                            <option value="">select priority</option>
                            @foreach ($priority as $key => $value)
                                <option @selected(request('priority') == $key) value="{{ $key }}"> {{ $value }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 pt-4"><button type="submit" class="btn btn-primary btn-sm">Search</button>
                        <a href="{{ route('tasks.index') }}" class="btn btn-secondary btn-sm">Reset</a>
                    </div>
                </div>
            </form>
        </div>

        <div class="card-body">
            <div class="border rounded-3 overflow-auto">
                <table class="table table-striped mb-0 table-responsive">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Title</th>
                            <th scope="col">Project</th>
                            <th scope="col">Assigned To</th>
                            <th scope="col">Status</th>
                            <th scope="col">Priority</th>
                            <th scope="col">Due Date</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tasks as $task)
                            <tr>
                                <th scope="row">{{ $task->id }}</th>
                                <td>{{ $task->title }}</td>
                                <td>{{ $task->project->name }}</td>
                                <td>{{ $task->assignedTo->name ?? '' }}</td>
                                <td>{{ ucfirst(str_replace('_', ' ', $task->status)) }}</td>
                                <td>{{ ucfirst($task->priority) }}</td>
                                <td>{{ $task->due_date?->format('d M Y') ?? 'Not set' }}</td>
                                <td>
                                    <a class="btn btn-sm btn-outline-primary"
                                        href="{{ route('tasks.show', $task) }}">View &
                                        Update
                                        Task</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">No records found!</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="pt-2">
                    {{ $tasks->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
