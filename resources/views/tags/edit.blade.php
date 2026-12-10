@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">Create Tag</div>

        <div class="card-body">
            <form action="{{ route('tags.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Tag Name</label>

                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $tag->name ?? '') }}" required>

                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Update Tag
                </button>

                <a href="{{ route('tags.index') }}" class="btn btn-secondary">
                    Cancel
                </a>

            </form>
        </div>
    </div>
@endsection
