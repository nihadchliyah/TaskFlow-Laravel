<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $stats = [
            'total_tasks' => Task::count(),
            'done_tasks' => Task::where('done', true)->count(),
            'pending_tasks' => Task::where('done', false)->count(),
        ];

        return view('home', compact('stats'));
    }
}
