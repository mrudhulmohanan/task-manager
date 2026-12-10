@extends('layouts.app')

@section('title', 'Edit Project')

@section('content')
    <style>
        .form-hero {
            background: #1e2a5a;
            color: #fff;
        }

        .form-panel {
            border: 1px solid #e5e7eb;
            border-radius: 1rem;
            overflow: hidden;
        }

        .form-panel .form-label {
            font-weight: 600;
            color: #374151;
        }
    </style>

    @php
        // Keep an already-passed deadline valid, so the form can still be saved
        $minDate = $project->deadline?->isPast() ? $project->deadline->format('Y-m-d') : now()->toDateString();
    @endphp

    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">
            <div class="card form-panel shadow-sm">
                <div class="form-hero p-4 text-break">
                    <h3 class="fw-bold mb-1">Edit Project</h4>
                    <p class="mb-0 opacity-75">{{ $project->name }}</p>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('projects.update', $project) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label">Project name</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $project->name) }}"
                                required class="form-control form-control-lg @error('name') is-invalid @enderror"
                                placeholder="Enter project name">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea id="description" name="description" rows="4"
                                class="form-control @error('description') is-invalid @enderror" placeholder="What is this project about?">{{ old('description', $project->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="deadline" class="form-label">Deadline</label>
                            <input type="date" id="deadline" name="deadline" min="{{ $minDate }}"
                                value="{{ old('deadline', $project->deadline?->format('Y-m-d')) }}"
                                class="form-control @error('deadline') is-invalid @enderror">
                            @error('deadline')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2 border-top pt-3">
                            <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary px-4">Update Project</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
