@extends('layouts.app')
@section('content')
    <div>
        <div class="card">
            <div class="card-header d-flex align-items-center w-100">
                <h4>Task Details</h4>

                <div class="ms-auto d-flex align-items-center gap-2">
                    <a href="{{ url()->previous() }}" class="btn btn-secondary btn-sm">Back</a>
                </div>
            </div>

            <div class="card-body">
                <form action="{{ route('tasks.updateStatus', $task) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <label for="name" class="form-label">Task name</label>
                            <input type="text" readonly class="form-control" value="{{ $task->title }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="assigned_to_id" class="form-label">Assigned To</label>
                            <input readonly class="form-control" value="{{ $task->assignedTo->name ?? '' }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="due_date" class="form-label">Due Date</label>
                            <input readonly class="form-control" value="{{ $task->due_date?->format('d M Y') ?? '' }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tags</label>
                            <br />
                            @foreach ($task->tags ?? [] as $tag)
                                <span class="badge bg-primary">{{ $tag->name ?? '' }}</span>
                            @endforeach
                        </div>

                        <div class="col-md-6 mb-2">
                            <label for="description" class="form-label">Description</label>
                            <textarea readonly id="description" rows="3" class="form-control form-control-sm">{{ $task->description ?? '' }}</textarea>
                        </div>

                        <div class="col-md-6  mb-3">
                            <label for="priority" class="form-label">Priority</label>
                            <input readonly class="form-control" value="{{ $task->priority ?? '' }}" />
                        </div>

                        <div class="col-md-6  mb-3">
                            <label for="status" class="form-label">Status<strong class="text-danger">*</strong></label>
                            <select class="form-control" name="status" id="status">
                                <option value="">select status</option>
                                @foreach ($status as $key => $value)
                                    <option @selected(old('status', $task->status) == $key) value="{{ $key }}"> {{ $value }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-12 float-end">
                            @can('updateStatus', $task)
                                <button type="submit" class="float-end btn btn-primary">Update Status</button>
                            @endcan
                        </div>
                </form>
            </div>

            </form>
        </div>
    </div>
    </div>
@endsection
