@extends('layouts.app')

@section('title', 'Create Project')

@section('content')

    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-sm">
                <div class="card-header">
                    <h4 class="mb-0">Edit Project</h4>
                </div>

                <div class="card-body">

                    <form action="{{ route('projects.update', $project) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Project Name</label>

                            <input type="text" name="name" value="{{ old('name', $project->name ?? '') }}"
                                class="form-control @error('name') is-invalid @enderror" placeholder="Enter project name">

                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>

                            <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="4"
                                placeholder="Enter project description">{{ old('description', $project->description ?? '') }}</textarea>

                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deadline</label>

                            <input type="date" name="deadline" min="{{ now()->toDateString() }}"
                                value="{{ old('deadline', isset($project) && $project->deadline ? $project->deadline->format('Y-m-d') : '') }}"
                                class="form-control @error('deadline') is-invalid @enderror">

                            @error('deadline')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">
                            Update Project
                        </button>

                        <a href="{{ route('projects.index') }}" class="btn btn-secondary">
                            Cancel
                        </a>


                    </form>

                </div>
            </div>

        </div>
    </div>

@endsection
