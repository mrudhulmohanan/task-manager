<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class MyTaskController extends Controller
{
    public function index(Request $request)
    {
        // Log::info("here");
        $query = Auth::user()
            ->assignedTasks()
            ->with(['project', 'tags']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $tasks = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('tasks.list', compact('tasks'));
    }
}
