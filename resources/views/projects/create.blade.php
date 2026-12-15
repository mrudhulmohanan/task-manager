@extends('layouts.app')
@section('content')
@section('title')
    {{ __('Create Project') }}
@endsection
<div class="container mt-4">
    <div class="card">
        <div class="card-header">Create Project</div>

        <div class="card-body">
            <form action="{{ route('projects.store') }}" method="POST">
                @csrf

                <div class="mb-2">
                    <label for="name" class="form-label">Project name<strong class="text-danger">*</strong></label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                        class="form-control form-control-sm" required>
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-2">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" rows="3" class="form-control form-control-sm">{{ old('description') }}</textarea>
                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="deadline" class="form-label">Deadline</label>
                    <input type="date" id="deadline" name="deadline" value="{{ old('deadline') }}"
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
