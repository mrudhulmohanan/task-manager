@extends('layouts.app')
@section('content')
@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Edit Project') }}
    </h2>
@endsection
    <div class="container mt-4" >
        <div class="card">
            <div class="card-header">Edit Project</div>

            <div class="card-body">
                <form action="{{ route('projects.update', $project) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-2">
                        <label for="name" class="form-label">Project name<strong class="text-danger">*</strong></label>
                        <input type="text" id="name" name="name" value="{{ old('name') ?? $project->name }}"
                            class="form-control form-control-sm" required>
                        @error('name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-2">
                        <label for="description" class="form-label">Description</label>
                        <textarea id="description" name="description" rows="3" class="form-control form-control-sm">{{ old('description') ?? $project->description }}</textarea>
                        @error('description')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="deadline" class="form-label">Deadline</label>
                        <input type="date" id="deadline" name="deadline" value="{{ old('deadline') ?? $project->deadline }}"
                             class="form-control form-control-sm">
                        @error('deadline')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary btn-sm">Save</button>
                </form>
            </div>
        </div>
    </div>
@endsection
