@extends('layouts.app')
@section('content')
@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Create Project') }}
    </h2>
@endsection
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
                            Owner
                        </th>
                        <td>
                            {{ $project->owner->name }}
                        </td>
                    </tr>

                    <tr>
                        <th>
                            Deadline
                        </th>
                        <td>
                            {{ $project->deadline?->format('d M Y') ?? 'Not set' }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h6>Edit Task</h6>
            {{-- <a href="{{ url()->previous() }}" class="btn btn-secondary btn-sm">Back</a> --}}
        </div>

        <div class="card-body">
            <form action="{{ route('projects.tasks.update', [$project, $task]) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-2">
                        <label for="name" class="form-label">Task name<strong class="text-danger">*</strong></label>
                        <input type="text" id="title" name="title" value="{{ old('title') ?? $task->title }}"
                            class="form-control form-control-sm" required>
                        @error('title')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="assigned_to_id" class="form-label">Assigned To</label>
                        <select class="form-control" name="assigned_to_id" id="assigned_to_id">
                            <option value="">Select User</option>
                            @foreach ($users as $key => $value)
                                <option @selected(old('assigned_to_id', $task->assigned_to_id) == $key) value="{{ $key }}"> {{ $value }}
                                </option>
                            @endforeach
                        </select>
                        @error('assigned_to_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="due_date" class="form-label">Due Date</label>
                        <input type="date" id="due_date" name="due_date"
                            value="{{ old('due_date', $task->due_date) ?? $task->due_date }}"
                            class="form-control form-control-sm">
                        @error('due_date')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6  mb-3">
                        <label for="status" class="form-label">Status<strong class="text-danger">*</strong></label>
                        <select class="form-control" name="status" id="status">
                            <option value="">select status</option>
                            @foreach ($status as $key => $value)
                                <option @selected(old('status', $task->status) == $key) value="{{ $key }}"> {{ $value }}
                                </option>
                            @endforeach
                        </select>
                        @error('status')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="tags" class="form-label">Tags</label>
                        <select class="form-control" multiple name="tags[]" id="tags">
                            @foreach ($tags as $tag)
                                <option @selected(in_array($tag->id, old('tags', $task->tags->pluck('id')->all()))) value="{{ $tag->id }}"> {{ $tag->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('tags')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-2">
                        <label for="description" class="form-label">Description</label>
                        <textarea id="description" name="description" rows="3" class="form-control form-control-sm">{{ old('description') ?? $task->description }}</textarea>
                        @error('description')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6  mb-3">
                        <label for="priority" class="form-label">Priority<strong class="text-danger">*</strong></label>
                        <select class="form-control" name="priority" id="priority">
                            <option value="">select priority</option>
                            @foreach ($priority as $key => $value)
                                <option @selected(old('priority', $task->priority) == $key) value="{{ $key }}"> {{ $value }}
                                </option>
                            @endforeach
                        </select>
                        @error('priority')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <button type="submit" class="float-end btn btn-primary">Update Task</button>
            </form>
        </div>
    </div>
</div>
@endsection
