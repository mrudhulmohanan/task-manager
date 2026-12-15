@extends('layouts.app')
@section('content')
@section('title')
    {{ __('Tags') }}
@endsection
<div class="">
    <div class="card">
        <div class="card-header d-flex align-items-center w-100">
            <h4 class="mb-0">Tags</h4>

            <div class="ms-auto d-flex align-items-center gap-2">
                <span class="fw-bold">Total: {{ $tags->total() }}</span>
                <a class="btn btn-sm btn-primary" href="{{ route('tags.create') }}">Create</a>
            </div>
        </div>
        <div class="card-body">
            <div class="border rounded-3 overflow-auto">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Name</th>
                            <th scope="col">Created At</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tags as $tag)
                            <tr>
                                <th scope="row">{{ $tag->id }}</th>
                                <td>{{ $tag->name }}</td>
                                <td>{{ Carbon\Carbon::parse($tag->created_at)->format('d M Y') }}</td>
                                <td>
                                    <a class="btn btn-sm btn-outline-primary"
                                        href="{{ route('tags.edit', $tag) }}">Edit</a>
                                    <form action="{{ route('tags.destroy', $tag) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Are you sure you want to delete this tag?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-3">
                    {{ $tags->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
