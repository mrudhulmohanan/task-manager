@extends('layouts.app')

@section('content')
    <style>
        .dash-hero {
            background: #1e2a5a;
            color: #fff;
            border-radius: 1rem;
        }

        .dash-card {
            display: block;
            height: 100%;
            padding: 1.5rem;
            background: #fff;
            color: #1f2937;
            text-decoration: none;
            border: 1px solid #e5e7eb;
            border-top: 4px solid var(--accent);
            border-radius: .75rem;
        }

        .dash-card:hover,
        .dash-card:focus-visible {
            color: #1f2937;
            border-color: var(--accent);
            box-shadow: 0 .5rem 1.25rem rgba(30, 42, 90, .12);
        }

        .dash-count {
            font-size: 3rem;
            font-weight: 700;
            line-height: 1.1;
        }

        .dash-link {
            color: var(--accent);
            font-weight: 600;
        }
    </style>

    <div class="dash-hero p-4 p-md-5 mb-4">
        <h3 class="fw-bold mb-2">Welcome back, {{ Auth::user()->name }}</h3>
        <p class="mb-0 opacity-75">
            {{ now()->format('l, j F Y') }}. Open tasks assigned to you: {{ $openTasksCount }}.
        </p>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <a href="{{ route('projects.index') }}" class="dash-card" style="--accent: #4f46e5;">
                <div class="text-muted">My projects</div>
                <div class="dash-count my-2">{{ $myProjectsCount }}</div>
                <span class="dash-link">View projects</span>
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ route('tasks.my-tasks') }}" class="dash-card" style="--accent: #0f766e;">
                <div class="text-muted">Tasks assigned to me</div>
                <div class="dash-count my-2">{{ $assignedTasksCount }}</div>
                <span class="dash-link">View my tasks</span>
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ route('tasks.my-tasks', ['status' => 'todo']) }}" class="dash-card" style="--accent: #b45309;">
                <div class="text-muted">My open tasks</div>
                <div class="dash-count my-2">{{ $openTasksCount }}</div>
                <span class="dash-link">View to-do tasks</span>
            </a>
        </div>
    </div>
@endsection
