@extends('layouts.app')
@section('content')
@section('title')
    {{ __('Users') }}
@endsection
<div class="">
    <div class="card">
        <div class="card-header d-flex align-items-center w-100">
            <h4 class="mb-0">Users</h4>

            <div class="ms-auto d-flex align-items-center gap-2">
                <span class="fw-bold">Total: {{ $users->total() }}</span>
                <a class="btn btn-sm btn-primary" href="{{ route('users.create') }}">Create</a>
            </div>
        </div>
        <div class="card-body">
            <div class="border rounded-3 overflow-auto">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Created At</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <th scope="row">{{ $user->id }}</th>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ Carbon\Carbon::parse($user->created_at)->format('d M Y') }}</td>
                                <td>
                                    <a class="btn btn-sm btn-outline-primary"
                                        href="{{ route('users.edit', $user) }}">Edit</a>
                                    @if ($user->id !== auth()->user()->id)
                                        <form action="{{ route('users.destroy', $user) }}" method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Are you sure you want to delete this User?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-3">
                    {{ $users->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
