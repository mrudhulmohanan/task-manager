<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Http\Requests\TaskStatusRequest;
use App\Models\Project;
use App\Models\Tag;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Project $project)
    {
        $this->authorize('view', $project);

        $tasks = $project->tasks()
            ->with(['assignee', 'tags'])
            ->latest()
            ->paginate(10);
        // dd($tasks);
        return view('tasks.index', compact('project', 'tasks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Project $project)
    {
        $this->authorize('create', [Task::class, $project]);

        $users = User::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('tasks.create', compact(
            'project',
            'users',
            'tags'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(
        TaskRequest $request,
        Project $project
    ) {
        $this->authorize('create', [Task::class, $project]);

        $validated = $request->validated();

        $tagIds = $validated['tags'] ?? [];

        unset($validated['tags']);

        $task = DB::transaction(function () use (
            $project,
            $validated,
            $tagIds
        ) {
            $task = $project->tasks()->create($validated);

            $task->tags()->sync($tagIds);

            return $task;
        });

        return redirect()
            ->route('projects.tasks.show', [$project, $task])
            ->with('success', 'Task created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project, Task $task)
    {
        $this->authorize('view', $task);

        $task->load(['project.owner', 'assignee', 'tags']);

        return view('tasks.show', compact('project', 'task'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project, Task $task)
    {
        $this->authorize('update', $task);

        $users = User::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        $task->load('tags');

        return view('tasks.edit', compact(
            'project',
            'task',
            'users',
            'tags'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        TaskRequest $request,
        Project $project,
        Task $task
    ) {
        $this->authorize('update', $task);

        $validated = $request->validated();

        $tagIds = $validated['tags'] ?? [];

        unset($validated['tags']);

        DB::transaction(function () use (
            $task,
            $validated,
            $tagIds
        ) {
            $task->update($validated);

            // Attach new tags and detach removed tags
            $task->tags()->sync($tagIds);
        });

        return redirect()
            ->route('projects.tasks.show', [$project, $task])
            ->with('success', 'Task updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(
        Project $project,
        Task $task
    ) {
        $this->authorize('delete', $task);

        DB::transaction(function () use ($task) {
            $task->tags()->detach();
            $task->delete();
        });

        return redirect()
            ->route('projects.tasks.index', $project)
            ->with('success', 'Task deleted successfully.');
    }

    // Update only task status
    public function updateStatus(
        TaskStatusRequest $request,
        Project $project,
        Task $task
    ) {
        $this->authorize('changeStatus', $task);

        $task->update([
            'status' => $request->validated('status'),
        ]);

        return back()->with(
            'success',
            'Task status updated successfully.'
        );
    }

    // public function myTaskList(Request $request)
    // {
    //     $query = Auth::user()
    //         ->assignedTasks()
    //         ->with(['project', 'tags']);

    //     if ($request->filled('status')) {
    //         $query->where('status', $request->status);
    //     }

    //     if ($request->filled('priority')) {
    //         $query->where('priority', $request->priority);
    //     }

    //     if ($request->filled('search')) {
    //         $query->where('title', 'like', '%' . $request->search . '%');
    //     }

    //     $tasks = $query->latest()
    //         ->paginate(10)
    //         ->withQueryString();

    //     return view('tasks.list', compact('tasks'));
    // }
}
