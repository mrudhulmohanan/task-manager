@extends('layouts.app')
@section('content')
@section('title')
    {{ __('Edit Tag') }}
@endsection
<div class="container mt-4">
    <div class="card">
        <div class="card-header">Edit Tag</div>

        <div class="card-body">
            <form action="{{ route('tags.update', $tag) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-2">
                    <label for="name" class="form-label">Tag name<strong class="text-danger">*</strong></label>
                    <input type="text" id="name" name="name" value="{{ old('name') ?? $tag->name ?? '' }}"
                        class="form-control form-control-sm" required>
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="my-2 float-start">
                    <button type="submit" class="btn btn-primary btn-sm">Update Tag</button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
