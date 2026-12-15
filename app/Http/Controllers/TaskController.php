<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskStatusUpdateRequest;
use App\Http\Requests\TaskStoreRequest;
use App\Http\Requests\TaskUpdateRequest;
use App\Http\Requests\TastUpdateRequest;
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
    public function index(Request $request)
    {
        // $this->authorize('viewAny', Task::class);
        $tasks = Task::where('assigned_to_id', Auth::id())
            ->when($request->filled('title'), function ($query) use ($request) {
                $query->where('title', 'like', '%' . $request->input('title') . '%');
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->input('status'));
            })
            ->when($request->filled('priority'), function ($query) use ($request) {
                $query->where('priority', $request->input('priority'));
            })
            // ;
            // dd($tasks->toSql(),$tasks->getBindings());
            ->with(['project', 'assignedTo', 'tags'])
            ->latest()
            ->paginate(10);

        $status = [
            'todo' => 'Todo',
            'in_progress' => 'In Progress',
            'done' => 'Done',

        ];

        $priority = [
            'low' => 'Low',
            'medium' => 'Medium',
            'high' => 'High',
        ];

        return view('tasks.index', compact('tasks', 'status', 'priority'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Project $project)
    {
        $this->authorize('create', [Task::class, $project]);

        $users = User::orderBy('name')->pluck('name', 'id');
        $tags = Tag::orderBy('name')->get();
        $status = [
            'todo' => 'Todo',
            'in_progress' => 'In Progress',
            'done' => 'Done',

        ];

        $priority = [
            'low' => 'Low',
            'medium' => 'Medium',
            'high' => 'High',
        ];

        return view('tasks.create', compact(
            'project',
            'users',
            'tags',
            'status',
            'priority'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TaskStoreRequest $request, Project $project)
    {
        $this->authorize('create', [Task::class, $project]);

        $data = $request->validated();

        $task = $project->tasks()->create($data);

        $task->tags()->sync($request->tags ?? []);

        return redirect()->route('projects.show', $project)
            ->with('success', 'Task created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project, Task $task)
    {
        $this->authorize('view', $task);

        $task->load(['project.owner', 'assignedTo', 'tags']);

        $status = [
            'todo' => 'Todo',
            'in_progress' => 'In Progress',
            'done' => 'Done',

        ];

        return view('tasks.show', compact('project', 'task', 'status'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project, Task $task)
    {
        $this->authorize('update', $task);

        $users = User::orderBy('name')->pluck('name', 'id');
        $tags = Tag::orderBy('name')->get();
        $status = [
            'todo' => 'Todo',
            'in_progress' => 'In Progress',
            'done' => 'Done',

        ];

        $priority = [
            'low' => 'Low',
            'medium' => 'Medium',
            'high' => 'High',
        ];


        return view('tasks.edit', compact('project', 'task', 'users', 'tags', 'status', 'priority'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TaskUpdateRequest $request, Project $project, Task $task)
    {
        $this->authorize('update', $task);

        $data = $request->validated();

        Db::transaction(function () use ($task, $data, $request) {
            $task->update($data);
            $task->tags()->sync($request->tags ?? []);
        });

        return redirect()->route('projects.show', $project)
            ->with('success', 'Task updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project, Task $task)
    {
        $this->authorize('delete', $task);

        DB::transaction(function () use ($task) {
            $task->tags()->detach();
            $task->delete();
        });

        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'Task deleted successfully.');
    }

    public function updateStatus(TaskStatusUpdateRequest $request, Task $task)
    {
        // dd($task);
        $this->authorize('updateStatus', $task);
        $validatedData = $request->validated();
        $task->update($validatedData);

        return redirect()->route('tasks.index')->with('success', 'Task Status updated succesfully');
    }
}
