<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Support\Facades\Auth;

class UserDashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();


        // Base Query
        $userTasks = Task::where('user_id', $userId);


        // KPIs
        $total = (clone $userTasks)->count();

        $pending = (clone $userTasks)
            ->where('status', 'pending')
            ->count();

        $completed = (clone $userTasks)
            ->where('status', 'completed')
            ->count();

        $averageRating = (clone $userTasks)
            ->where('status', 'completed')
            ->avg('rating') ?? 0;


        // Completion Rate
        $completionRate = $total > 0
            ? round(($completed / $total) * 100)
            : 0;


        $stats = [
            'total' => $total,
            'pending' => $pending,
            'completed' => $completed,
            'average_rating' => $averageRating,
            'completion_rate' => $completionRate,
        ];


        // Latest 5 Tasks
        $recentTasks = (clone $userTasks)
            ->latest()
            ->take(5)
            ->get();


        // Latest Admin Feedback
        $feedbacks = (clone $userTasks)
            ->whereNotNull('admin_comment')
            ->latest('updated_at')
            ->take(3)
            ->get();


        return view('user-dashboard', compact(
            'stats',
            'recentTasks',
            'feedbacks'
        ));
    }
}
