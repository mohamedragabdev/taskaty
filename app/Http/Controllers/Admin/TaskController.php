<?php

namespace App\Http\Controllers\Admin;

use App\Events\StatusUpdatEvent;
use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TaskController extends Controller
{
    /**
     * Admin Dashboard
     */
    public function index()
    {
        $stats = [
            'total' => Task::count(),

            'pending' => Task::where('status', 'pending')
                ->count(),

            'reviewing' => Task::where('status', 'reviewing')
                ->count(),

            'completed' => Task::where('status', 'completed')
                ->count(),

            'average_rating' => Task::where('status', 'completed')
                ->whereNotNull('rating')
                ->avg('rating') ?? 0,
        ];


        /*
        |--------------------------------------------------------------------------
        | Students
        |--------------------------------------------------------------------------
        |
        | لو عندك role column استخدم where('role', 'user')
        | لو مش موجود عندك، الكود الحالي سيجلب كل المستخدمين.
        |
        */

        $users = User::query()
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'email',
            ]);


        /*
        |--------------------------------------------------------------------------
        | Tasks Waiting For Review
        |--------------------------------------------------------------------------
        */

        $reviewingTasks = Task::with('user')
            ->where('status', 'reviewing')
            ->latest('updated_at')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | Recent Tasks
        |--------------------------------------------------------------------------
        */

        $recentTasks = Task::with('user')
            ->latest()
            ->limit(10)
            ->get();


        return view('dashboard', compact(
            'stats',
            'users',
            'reviewingTasks',
            'recentTasks'
        ));
    }


    /**
     * Create a new task for a student
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => [
                'required',
                'integer',
                'exists:users,id',
            ],

            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'required',
                'string',
                'max:10000',
            ],
        ]);


        Task::create([
            'user_id' => $validated['user_id'],

            'title' => $validated['title'],

            'description' => $validated['description'],

            'status' => 'pending',

            'file_path' => null,

            'rating' => null,

            'admin_comment' => null,

            'reviewed_at' => null,

            'reviewed_by' => null,
        ]);


        return back()->with(
            'success',
            'تم إضافة التاسك للطالب بنجاح.'
        );
    }


    /**
     * Show one task review page
     */
    public function show(Task $task)
    {
        $task->load('user');

        $fileInfo = null;
        $fileContent = null;

        if (
            $task->file_path &&
            Storage::disk('public')->exists($task->file_path)
        ) {
            $extension = strtolower(
                pathinfo(
                    $task->file_path,
                    PATHINFO_EXTENSION
                )
            );

            $textExtensions = [
                'html',
                'htm',
                'css',
                'scss',
                'sass',
                'js',
                'ts',
                'php',
                'json',
                'xml',
                'sql',
                'txt',
                'md',
                'py',
                'java',
                'c',
                'cpp',
                'h',
                'cs',
                'go',
                'rs',
                'sh',
                'yml',
                'yaml',
            ];

            $previewable = in_array(
                $extension,
                $textExtensions,
                true
            );

            $fileInfo = [
                'name' => basename($task->file_path),

                'extension' => $extension,

                'size' => Storage::disk('public')
                    ->size($task->file_path),

                'previewable' => $previewable,
            ];

            if ($previewable) {
                $fileContent = Storage::disk('public')
                    ->get($task->file_path);
            }
        }

        return view('admin.tasks', compact(
            'task',
            'fileInfo',
            'fileContent'
        ));
    }


    /**
     * Preview submitted task file
     */
    public function preview(Task $task)
    {
        /*
        |--------------------------------------------------------------------------
        | Make sure task has a submitted file
        |--------------------------------------------------------------------------
        */

        if (! $task->file_path) {

            return response()->json([
                'success' => false,
                'message' => 'لا يوجد ملف مرفوع لهذا التاسك.',
            ], 404);
        }


        /*
        |--------------------------------------------------------------------------
        | Check file exists
        |--------------------------------------------------------------------------
        */

        if (
            ! Storage::disk('public')
                ->exists($task->file_path)
        ) {

            return response()->json([
                'success' => false,
                'message' => 'الملف غير موجود في Storage.',
            ], 404);
        }


        $extension = strtolower(
            pathinfo(
                $task->file_path,
                PATHINFO_EXTENSION
            )
        );


        /*
        |--------------------------------------------------------------------------
        | Only text/code files can be shown inside code box
        |--------------------------------------------------------------------------
        */

        if (! $this->isTextFile($extension)) {

            return response()->json([
                'success' => true,

                'previewable' => false,

                'extension' => $extension,

                'message' => 'هذا النوع من الملفات لا يدعم المعاينة النصية.',
            ]);
        }


        /*
        |--------------------------------------------------------------------------
        | Read file
        |--------------------------------------------------------------------------
        */

        $content = Storage::disk('public')
            ->get($task->file_path);


        return response()->json([
            'success' => true,

            'previewable' => true,

            'file_name' => basename(
                $task->file_path
            ),

            'extension' => $extension,

            'content' => $content,
        ]);
    }

    public function update(Request $request, Task $task)
    {
        if ($task->status !== 'pending') {
            return back()->with(
                'error',
                'لا يمكن تعديل التاسك بعد تسليم الطالب للحل.'
            );
        }

        $validated = $request->validate([
            'user_id' => [
                'required',
                'integer',
                'exists:users,id',
            ],

            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'required',
                'string',
                'max:10000',
            ],
        ]);

        $task->user_id = $validated['user_id'];
        $task->title = $validated['title'];
        $task->description = $validated['description'];

        $task->save();

        return back()->with(
            'success',
            'تم تعديل التاسك بنجاح.'
        );
    }
    /**
     * Review and rate task
     */
    public function review(Request $request, Task $task)
    {
        abort_unless($task->status === 'reviewing', 403);

        $validated = $request->validate([
            'rating' => [
                'required',
                'numeric',
                'min:1',
                'max:10',
            ],

            'admin_comment' => [
                'required',
                'string',
                'max:5000',
            ],
        ]);

        $task->rating = $validated['rating'];
        $task->admin_comment = $validated['admin_comment'];
        $task->status = 'completed';
        $task->reviewed_at = now();
        $task->reviewed_by = Auth::id();

        $task->save();
        event(new StatusUpdatEvent($task));

        return redirect()
            ->route('dashboard')
            ->with('success', 'تم تقييم التاسك بنجاح');
    }

    /**
     * Download task submission
     */
    public function download(Task $task)
    {
        if (! $task->file_path) {

            return back()->with(
                'error',
                'لا يوجد ملف لهذا التاسك.'
            );
        }


        if (
            ! Storage::disk('public')
                ->exists($task->file_path)
        ) {

            return back()->with(
                'error',
                'الملف غير موجود.'
            );
        }


        return Storage::disk('public')
            ->download(
                $task->file_path,
                basename($task->file_path)
            );
    }


    /**
     * Delete task
     */
    public function destroy(Task $task)
    {
        /*
        |--------------------------------------------------------------------------
        | Delete submission file
        |--------------------------------------------------------------------------
        */

        if (
            $task->file_path &&
            Storage::disk('public')
            ->exists($task->file_path)
        ) {

            Storage::disk('public')
                ->delete($task->file_path);
        }


        /*
        |--------------------------------------------------------------------------
        | Delete task
        |--------------------------------------------------------------------------
        */

        $task->delete();


        return back()->with(
            'success',
            'تم حذف التاسك بنجاح.'
        );
    }


    /**
     * Check if file can be previewed as text
     */
    private function isTextFile(
        string $extension
    ): bool {

        $textExtensions = [
            'html',
            'htm',

            'css',
            'scss',
            'sass',

            'js',
            'ts',

            'php',

            'json',

            'xml',

            'sql',

            'txt',

            'md',

            'blade.php',

            'py',

            'java',

            'c',

            'cpp',

            'h',

            'cs',

            'go',

            'rs',

            'sh',

            'env',

            'yml',

            'yaml',
        ];


        return in_array(
            $extension,
            $textExtensions,
            true
        );
    }
}
