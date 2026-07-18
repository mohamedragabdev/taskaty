<?php

namespace App\Http\Controllers;

use App\Events\StatusUpdatEvent;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TasksController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tasks = Task::where('user_id', Auth::id())
            ->latest()
            ->get();
        return view('tasks', compact('tasks'));
    }
    public function submit(Request $request, Task $task)
    {
        abort_unless($task->user_id === Auth::id(), 403);
        abort_unless($task->status === 'pending', 403);

        $request->validate([
            'file' => [
                'required',
                'file',
                'max:10240',

                function ($attribute, $file, $fail) {
                    $allowed = [
                        'pdf',
                        'zip',
                        'rar',
                        'doc',
                        'docx',
                        'html',
                        'css',
                        'js',
                    ];

                    $extension = strtolower(
                        $file->getClientOriginalExtension()
                    );

                    if (! in_array($extension, $allowed, true)) {
                        $fail('نوع الملف غير مسموح.');
                    }
                },
            ],
        ]);

        $path = $request->file('file')->store(
            'task-submissions/' . Auth::id(),
            'public'
        );

        $task->file_path = $path;
        $task->status = 'reviewing';
        $task->save();
        event(new StatusUpdatEvent($task));

        return back()->with('success', 'تم رفع الملف بنجاح');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
        ]);

        Task::create([
            'user_id' => $validated['user_id'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'status' => 'pending',
            'file_path' => null,
            'rating' => null,
        ]);

        return back()->with('success', 'تم إضافة التاسك بنجاح');
    }
}
