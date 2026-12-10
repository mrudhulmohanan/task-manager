@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Tags</h3>

        <a href="{{ route('tags.create') }}" class="btn btn-primary">
            Add Tag
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Tasks Using This Tag</th>
                        <th width="180">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($tags as $tag)
                        <tr>
                            <td>{{ $tags->firstItem() + $loop->index }}</td>
                            <td>{{ $tag->name }}</td>
                            <td>{{ $tag->tasks_count }}</td>
                            <td>
                                <a href="{{ route('tags.edit', $tag) }}" class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form action="{{ route('tags.destroy', $tag) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Delete this tag?')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-danger">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">
                                No tags found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $tags->links() }}
        </div>
    </div>
@endsection
