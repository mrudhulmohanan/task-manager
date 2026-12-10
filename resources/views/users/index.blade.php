@extends('layouts.app')

@section('title', 'Users')

@section('content')
    <style>
        .user-hero {
            background: #1e2a5a;
            color: #fff;
            border-radius: 1rem;
        }

        .user-card {
            border: 1px solid #e5e7eb;
            border-radius: .75rem;
            overflow: hidden;
        }

        .user-table th {
            background: #f3f4f8;
            color: #4b5563;
            font-weight: 600;
        }

        .user-table th,
        .user-table td {
            padding: 1rem 1.25rem;
        }

        .user-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .user-avatar {
            width: 2.5rem;
            height: 2.5rem;
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #e0e7ff;
            color: #3730a3;
            border-radius: 50%;
            font-weight: 700;
        }
    </style>

    <div class="container py-4">
        <div class="user-hero d-flex flex-wrap justify-content-between align-items-center gap-3 p-4 mb-4">
            <div>
                <h3 class="fw-bold mb-1">Users</h4>
                <p class="mb-0 opacity-75">Manage registered users.</p>
            </div>

            <a href="{{ route('users.create') }}" class="btn btn-light fw-semibold">+ Add User</a>
        </div>

        {{-- @if (session('success'))
            <div id="success-alert" class="alert alert-success">{{ session('success') }}</div>
            <script>
                setTimeout(() => document.getElementById('success-alert')?.remove(), 3000);
            </script>
        @endif --}}

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="card user-card shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 user-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>User</th>
                            <th>Phone</th>
                            <th>Joined</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td class="text-muted">{{ $users->firstItem() + $loop->index }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="user-avatar" aria-hidden="true">
                                            {{ Str::upper(Str::substr($user->name, 0, 1)) }}
                                        </span>
                                        <div>
                                            <div class="fw-semibold">
                                                {{ $user->name }}
                                                @if (auth()->id() === $user->id)
                                                    <span class="badge text-bg-secondary ms-1">You</span>
                                                @endif
                                            </div>
                                            <small class="text-muted">{{ $user->email }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-nowrap">{{ $user->phone ?? '-' }}</td>
                                <td class="text-nowrap">{{ $user->created_at?->format('d M Y') ?? '-' }}</td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('users.edit', $user) }}"
                                        class="btn btn-sm btn-outline-secondary">Edit</a>

                                    @if (auth()->id() !== $user->id)
                                        <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline"
                                            onsubmit="return confirm('Are you sure you want to delete this user?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-5">No users found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">
            {{ $users->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection
