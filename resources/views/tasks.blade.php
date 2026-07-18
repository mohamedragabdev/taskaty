<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-gray-900 dark:text-white tracking-tight">
                    My Tasks
                </h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Track your submitted tasks and review results.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Statistics --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
                {{-- All Tasks --}}
                <div
                    class="bg-white dark:bg-gray-800/60 backdrop-blur-xl rounded-xl border border-gray-100 dark:border-gray-700/50 p-6 flex items-center justify-between shadow-sm">
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Tasks</p>
                        <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ $tasks->count() }}</p>
                    </div>
                    <div class="p-3 bg-indigo-50 dark:bg-indigo-900/20 text-indigo-600 dark:text-indigo-400 rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                            </path>
                        </svg>
                    </div>
                </div>

                {{-- Pending Tasks --}}
                <div
                    class="bg-white dark:bg-gray-800/60 backdrop-blur-xl rounded-xl border border-gray-100 dark:border-gray-700/50 p-6 flex items-center justify-between shadow-sm">
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Under Review</p>
                        <p class="text-3xl font-bold text-amber-500 mt-2">
                            {{ $tasks->where('status', 'pending')->count() }}</p>
                    </div>
                    <div class="p-3 bg-amber-50 dark:bg-amber-900/20 text-amber-500 rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>

                {{-- Completed Tasks --}}
                <div
                    class="bg-white dark:bg-gray-800/60 backdrop-blur-xl rounded-xl border border-gray-100 dark:border-gray-700/50 p-6 flex items-center justify-between shadow-sm">
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Completed</p>
                        <p class="text-3xl font-bold text-emerald-500 mt-2">
                            {{ $tasks->where('status', 'completed')->count() }}</p>
                    </div>
                    <div class="p-3 bg-emerald-50 dark:bg-emerald-900/20 text-emerald-500 rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Tasks List --}}
            <div
                class="bg-white dark:bg-gray-800/40 backdrop-blur-xl rounded-2xl border border-gray-100 dark:border-gray-700/50 shadow-sm overflow-hidden">
                <div
                    class="px-6 py-5 border-b border-gray-100 dark:border-gray-700/50 flex items-center justify-between bg-gray-50/50 dark:bg-gray-800/20">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">
                        Submitted Tasks
                    </h3>
                </div>

                @forelse($tasks as $task)
                    <div
                        class="p-6 border-b last:border-b-0 border-gray-100 dark:border-gray-700/50 hover:bg-gray-50/60 dark:hover:bg-gray-800/30 transition duration-200">
                        <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-6">

                            {{-- Task Information --}}
                            <div class="flex-1 space-y-3">
                                <div class="flex flex-wrap items-center gap-3">
                                    <h4 class="text-lg font-bold text-gray-900 dark:text-white">
                                        Task #{{ $task->id }}
                                    </h4>

                                    {{-- Status Badges --}}
                                    @if ($task->status === 'pending')
                                        <span
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold text-amber-700 bg-amber-50 dark:bg-amber-900/20 dark:text-amber-400 rounded-md border border-amber-200/60 dark:border-amber-800/30">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                            Under Review
                                        </span>
                                    @elseif($task->status === 'completed')
                                        <span
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold text-emerald-700 bg-emerald-50 dark:bg-emerald-900/20 dark:text-emerald-400 rounded-md border border-emerald-200/60 dark:border-emerald-800/30">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Completed
                                        </span>
                                    @endif

                                    <span class="text-xs text-gray-400 dark:text-gray-500 flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        {{ $task->created_at->diffForHumans() }}
                                    </span>
                                </div>

                                {{-- Status Message Alerts --}}
                                @if ($task->status === 'pending')
                                    <div
                                        class="p-4 rounded-xl bg-amber-50/50 dark:bg-amber-950/10 border border-amber-100 dark:border-amber-900/30">
                                        <p class="text-sm text-amber-800 dark:text-amber-300/90 leading-relaxed">
                                            Your task has been submitted successfully. It is currently being reviewed by
                                            our team.
                                        </p>
                                    </div>
                                @elseif($task->status === 'completed')
                                    <div
                                        class="p-5 rounded-xl bg-gray-50 dark:bg-gray-800/50 border border-gray-100 dark:border-gray-700/50 space-y-3">
                                        <div class="flex items-center justify-between flex-wrap gap-2">
                                            <p
                                                class="text-sm font-semibold text-emerald-600 dark:text-emerald-400 flex items-center gap-1.5">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                Review Completed
                                            </p>

                                            {{-- Rating Badge --}}
                                            <div
                                                class="inline-flex items-center gap-1 bg-white dark:bg-gray-700 px-2.5 py-1 rounded-lg border border-gray-200 dark:border-gray-600 shadow-sm">
                                                <svg class="w-4 h-4 text-amber-400 fill-current" viewBox="0 0 20 20">
                                                    <path
                                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                                </svg>
                                                <span
                                                    class="text-sm font-bold text-gray-900 dark:text-white">{{ $task->rating }}</span>
                                            </div>
                                        </div>

                                        {{-- Admin Comment --}}
                                        @if ($task->admin_comment)
                                            <div class="pt-3 border-t border-gray-200/60 dark:border-gray-700/60">
                                                <p
                                                    class="text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider mb-1">
                                                    Reviewer Comment
                                                </p>
                                                <p class="text-sm text-gray-600 dark:text-gray-300 leading-relaxed">
                                                    {{ $task->admin_comment }}
                                                </p>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </div>

                            {{-- Actions --}}
                            <div class="flex-shrink-0 self-end md:self-start">
                                <a href="{{ Storage::url($task->file_path) }}" target="_blank"
                                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-200 text-sm font-medium rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm transition duration-200 focus:ring-2 focus:ring-indigo-500/20">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                        </path>
                                    </svg>
                                    View File
                                </a>
                            </div>

                        </div>
                    </div>
                @empty
                    {{-- Empty State --}}
                    <div class="py-20 text-center">
                        <div
                            class="mx-auto w-16 h-16 rounded-2xl bg-gray-50 dark:bg-gray-800/50 flex items-center justify-center mb-4 border border-gray-100 dark:border-gray-700/60">
                            <svg class="w-8 h-8 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414A1 1 0 0119 9.414V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-gray-900 dark:text-white">
                            No tasks submitted yet
                        </h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400 max-w-xs mx-auto">
                            Your submitted tasks and their review status will appear right here.
                        </p>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>
