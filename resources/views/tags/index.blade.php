@extends('layouts.app')

@section('title', 'Tags')

@section('content')
    <style>
        .tag-hero {
            background: #1e2a5a;
            color: #fff;
            border-radius: 1rem;
        }

        .tag-card {
            border: 1px solid #e5e7eb;
            border-radius: .75rem;
            overflow: hidden;
        }

        .tag-table th {
            background: #f3f4f8;
            color: #4b5563;
            font-weight: 600;
        }

        .tag-table th,
        .tag-table td {
            padding: 1rem 1.25rem;
        }

        .tag-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .tag-chip {
            background: #e0e7ff;
            color: #3730a3;
        }
    </style>

    <div class="tag-hero d-flex flex-wrap justify-content-between align-items-center gap-3 p-4 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Tags</h4>
        </div>

        <a href="{{ route('tags.create') }}" class="btn btn-light fw-semibold">+ Add Tag</a>
    </div>

    {{-- @if (session('success'))
        <div id="success-alert" class="alert alert-success">{{ session('success') }}</div>
        <script>
            setTimeout(() => document.getElementById('success-alert')?.remove(), 3000);
        </script>
    @endif --}}

    <div class="card tag-card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 tag-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Tasks using this tag</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($tags as $tag)
                        <tr>
                            <td class="text-muted">{{ $tags->firstItem() + $loop->index }}</td>
                            <td>
                                <span class="badge rounded-pill fs-6 tag-chip">{{ $tag->name }}</span>
                            </td>
                            <td>{{ $tag->tasks_count }} {{ Str::plural('task', $tag->tasks_count) }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('tags.edit', $tag) }}" class="btn btn-sm btn-outline-secondary">Edit</a>

                                <form action="{{ route('tags.destroy', $tag) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Delete this tag?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-5">
                                No tags yet. Add one to start labelling tasks.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $tags->links('pagination::bootstrap-5') }}
    </div>
@endsection
