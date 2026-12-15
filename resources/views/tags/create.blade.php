@extends('layouts.app')
@section('content')
@section('title')
    {{ __('Create Tag') }}
@endsection
<div class="container mt-4">
    <div class="card">
        <div class="card-header">Create Tag</div>

        <div class="card-body">
            <form action="{{ route('tags.store') }}" method="POST">
                @csrf

                <div class="mb-2">
                    <label for="name" class="form-label">Tag name<strong class="text-danger">*</strong></label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                        class="form-control form-control-sm" required>
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="mb-2 float-start">
                    <button type="submit" class="btn btn-primary btn-sm">Create Tag</button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
