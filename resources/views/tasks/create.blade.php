@extends('layouts.app')

@section('title', 'Create Task')

@section('content')

    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-sm">

                <div class="card-header">
                    <h4>Create Task</h4>
                    <small class="text-muted">
                        Project: {{ $project->name }}
                    </small>
                </div>

                <div class="card-body">

                    <form method="POST" action="{{ route('projects.tasks.store', $project) }}">

                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Task Title</label>

                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                                value="{{ old('title', $task->title ?? '') }}">

                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>

                            <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="4">{{ old('description', $task->description ?? '') }}</textarea>

                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Assign To</label>

                            <select name="assigned_to" class="form-select @error('assigned_to') is-invalid @enderror">
                                <option value="">Unassigned</option>

                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}"
                                        {{ (string) old('assigned_to', $task->assigned_to ?? '') === (string) $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>

                            @error('assigned_to')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status</label>

                                <select name="status" class="form-select @error('status') is-invalid @enderror">
                                    @foreach ([
                                        'todo' => 'To Do',
                                        'in_progress' => 'In Progress',
                                        'done' => 'Done',
                                    ] as $value => $label)
                                        <option value="{{ $value }}"
                                            {{ old('status', $task->status ?? 'todo') === $value ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Priority</label>

                                <select name="priority" class="form-select @error('priority') is-invalid @enderror">
                                    @foreach (['low', 'medium', 'high'] as $priority)
                                        <option value="{{ $priority }}"
                                            {{ old('priority', $task->priority ?? 'medium') === $priority ? 'selected' : '' }}>
                                            {{ ucfirst($priority) }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('priority')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <div class="mb-3">
                            <label class="form-label">Due Date</label>

                            <input type="date" name="due_date"
                                value="{{ old('due_date', isset($task) && $task->due_date ? $task->due_date->format('Y-m-d') : '') }}"
                                class="form-control @error('due_date') is-invalid @enderror">

                            @error('due_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tags</label>

                            @php
                                $selectedTags = old('tags', isset($task) ? $task->tags->pluck('id')->all() : []);
                            @endphp

                            <select name="tags[]" multiple class="form-select @error('tags') is-invalid @enderror"
                                size="5">

                                @foreach ($tags as $tag)
                                    <option value="{{ $tag->id }}"
                                        {{ in_array($tag->id, $selectedTags) ? 'selected' : '' }}>
                                        {{ $tag->name }}
                                    </option>
                                @endforeach

                            </select>

                            @error('tags')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror

                            @error('tags.*')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">
                           Create Task
                        </button>

                        <a href="{{ route('projects.tasks.index', $project) }}" class="btn btn-secondary">
                            Cancel
                        </a>


                    </form>

                </div>

            </div>

        </div>
    </div>

@endsection
