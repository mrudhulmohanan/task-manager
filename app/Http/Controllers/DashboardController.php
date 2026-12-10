<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $myProjectsCount = $user->projects()->count();

        $assignedTasksCount = $user->assignedTasks()->count();

        $openTasksCount = $user->assignedTasks()
            ->whereIn('status', ['todo', 'in_progress'])
            ->count();

        return view('dashboard', compact(
            'myProjectsCount',
            'assignedTasksCount',
            'openTasksCount'
        ));
    }
}
