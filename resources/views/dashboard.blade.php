<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <!-- Bootstrap 5 & Icons CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --page-bg: #f8fafc;
            --primary: #6366f1;
            --purple: #8b5cf6;
            --green: #10b981;
            --orange: #f59e0b;
            --coral: #fb7775;
            --dark: #1e1e2f;
            --primary-grad: linear-gradient(135deg, var(--primary), var(--purple));
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--page-bg) !important;
            color: #0f172a;
        }

        /* Glassmorphic & Modern Cards */
        .dashboard-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: 24px;
            box-shadow: 0 8px 30px rgba(40, 44, 70, 0.03);
        }

        /* Subtle Glow Background Effects */
        .glow-wrapper {
            position: relative;
            overflow: hidden;
            min-height: 100vh;
        }

        .glow-1 {
            position: absolute;
            top: -10%;
            left: -5%;
            width: 40%;
            height: 40%;
            background: rgba(99, 102, 241, 0.05);
            filter: blur(120px);
            pointer-events: none;
        }

        .glow-2 {
            position: absolute;
            bottom: 10%;
            right: -5%;
            width: 50%;
            height: 50%;
            background: rgba(168, 85, 247, 0.05);
            filter: blur(130px);
            pointer-events: none;
        }

        /* Gradient Button */
        .btn-gradient {
            border: 0;
            color: #fff !important;
            background: var(--primary-grad);
            box-shadow: 0 8px 20px rgba(99, 102, 241, 0.2);
            transition: all 0.2s ease;
        }

        .btn-gradient:hover {
            opacity: 0.95;
            transform: translateY(-1px);
            box-shadow: 0 10px 22px rgba(99, 102, 241, 0.3);
        }

        /* Hero Header Customization */
        .admin-hero {
            min-height: 200px;
            padding: 40px;
            color: #fff;
            position: relative;
            background: linear-gradient(135deg, #1e1e2f, #2d2d44);
            border: none;
        }

        .admin-hero::after {
            content: "";
            position: absolute;
            width: 260px;
            height: 260px;
            border-radius: 50%;
            right: -40px;
            top: -80px;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.4), rgba(139, 92, 246, 0.05));
            pointer-events: none;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 50px;
            background: rgba(255, 255, 255, 0.1);
            font-size: 12px;
            font-weight: 500;
        }

        /* KPIs Components */
        .kpi-card {
            padding: 24px;
        }

        .kpi-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 16px;
            font-size: 20px;
        }

        .icon-purple {
            color: var(--primary);
            background: rgba(99, 102, 241, 0.08);
        }

        .icon-orange {
            color: #d97706;
            background: rgba(245, 158, 11, 0.1);
        }

        .icon-green {
            color: #059669;
            background: rgba(16, 185, 129, 0.08);
        }

        .kpi-label {
            color: #94a3b8;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.8px;
        }

        .kpi-value {
            margin-top: 16px;
            font-size: 32px;
            font-weight: 800;
            color: #0f172a;
        }

        /* Review Queue Styling */
        .submission-row {
            padding: 20px;
            border-radius: 16px;
            background: rgba(248, 250, 252, 0.6);
            border: 1px solid rgba(241, 245, 249, 0.9);
            transition: all 0.2s ease-in-out;
        }

        .submission-row:hover {
            transform: translateY(-2px);
            background: #fff;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.02);
            border-color: rgba(99, 102, 241, 0.15);
        }

        .student-avatar {
            width: 44px;
            height: 44px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            color: #fff;
            font-weight: 700;
            background: linear-gradient(135deg, #6366f1, #a855f7);
        }

        /* Custom Badges */
        .review-badge {
            color: #d97706;
            background: rgba(245, 158, 11, 0.08);
            font-weight: 600;
        }

        .pending-badge {
            color: var(--primary);
            background: rgba(99, 102, 241, 0.08);
            font-weight: 600;
        }

        .completed-badge {
            color: #059669;
            background: rgba(16, 185, 129, 0.08);
            font-weight: 600;
        }

        /* Recent Activity Timeline */
        .activity-line {
            position: relative;
            padding-left: 28px;
            padding-bottom: 24px;
        }

        .activity-line:not(:last-child)::before {
            content: "";
            position: absolute;
            left: 7px;
            top: 22px;
            width: 2px;
            height: calc(100% - 10px);
            background: #f1f5f9;
        }

        .activity-dot {
            position: absolute;
            left: 0;
            top: 6px;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            border: 4px solid #fff;
        }

        /* Forms Elements */
        .modal-content {
            border: 0;
            border-radius: 24px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.1);
        }

        .form-control,
        .form-select {
            min-height: 46px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }

        textarea.form-control {
            min-height: 120px;
        }

        .section-title {
            font-weight: 800;
            color: #0f172a;
            tracking: -0.5px;
        }
    </style>
</head>

<body>

    <div class="glow-wrapper py-5">
        <div class="glow-1"></div>
        <div class="glow-2"></div>

        <div class="container-fluid px-3 px-lg-5 position-relative" style="max-width: 1440px; z-index: 10;">

            {{-- ================================================= --}}
            {{-- Action Header Bar --}}
            {{-- ================================================= --}}
            <header class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                <div>
                    <h2 class="fw-extrabold text-dark tracking-tight mb-1" style="font-weight: 800;">Admin Dashboard
                    </h2>
                    <p class="text-muted small mb-0">Manage tasks and review student submissions</p>
                </div>
                <button class="btn btn-gradient rounded-pill px-4 py-2.5 fw-semibold" data-bs-toggle="modal"
                    data-bs-target="#createTaskModal">
                    <i class="bi bi-plus-lg me-2"></i> Add New Task
                </button>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-gradient rounded-pill px-4 py-2.5 fw-semibold">LogOut</button>
                </form>
            </header>

            {{-- ================================================= --}}
            {{-- Alerts Notification System --}}
            {{-- ================================================= --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 p-3 mb-4 shadow-sm"
                    role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 p-3 mb-4 shadow-sm"
                    role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger rounded-4 border-0 p-3 mb-4 shadow-sm">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- ================================================= --}}
            {{-- Hero Greeting Section --}}
            {{-- ================================================= --}}
            <section class="dashboard-card admin-hero mb-4 overflow-hidden shadow-sm border-0">
                <div class="position-relative" style="z-index: 2;">
                    <span class="hero-badge">
                        <i class="bi bi-shield-check"></i> Administration Panel
                    </span>
                    <h1 class="fw-bold mt-4 mb-2 text-white">Welcome back, {{ auth()->user()->name }}</h1>
                    <p class="text-white-50 mb-4">
                        You currently have <strong class="text-white">{{ $stats['reviewing'] }}</strong> submissions
                        waiting for review.
                    </p>
                    <button class="btn btn-light rounded-pill px-4 py-2 fw-semibold shadow-sm text-dark"
                        data-bs-toggle="modal" data-bs-target="#createTaskModal">
                        <i class="bi bi-plus-lg me-2"></i> Create Task
                    </button>
                </div>
            </section>

            {{-- ================================================= --}}
            {{-- KPIs Performance Matrix Grid --}}
            {{-- ================================================= --}}
            <section class="row g-4 mb-4">
                <!-- KPI Card 1 -->
                <div class="col-sm-6 col-xl-3">
                    <div class="dashboard-card kpi-card h-100">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <span class="kpi-label">TOTAL TASKS</span>
                                <div class="kpi-value">{{ $stats['total'] }}</div>
                            </div>
                            <div class="kpi-icon icon-purple"><i class="bi bi-files"></i></div>
                        </div>
                        <div class="text-muted small mt-3">All assigned tasks</div>
                    </div>
                </div>

                <!-- KPI Card 2 -->
                <div class="col-sm-6 col-xl-3">
                    <div class="dashboard-card kpi-card h-100">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <span class="kpi-label">WAITING SUBMISSION</span>
                                <div class="kpi-value">{{ $stats['pending'] }}</div>
                            </div>
                            <div class="kpi-icon icon-purple"><i class="bi bi-hourglass"></i></div>
                        </div>
                        <div class="text-muted small mt-3">Not submitted yet</div>
                    </div>
                </div>

                <!-- KPI Card 3 -->
                <div class="col-sm-6 col-xl-3">
                    <div class="dashboard-card kpi-card h-100">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <span class="kpi-label">NEEDS REVIEW</span>
                                <div class="kpi-value">{{ $stats['reviewing'] }}</div>
                            </div>
                            <div class="kpi-icon icon-orange"><i class="bi bi-search"></i></div>
                        </div>
                        <div class="text-muted small mt-3">Waiting for your review</div>
                    </div>
                </div>

                <!-- KPI Card 4 -->
                <div class="col-sm-6 col-xl-3">
                    <div class="dashboard-card kpi-card h-100">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <span class="kpi-label">COMPLETED</span>
                                <div class="kpi-value">{{ $stats['completed'] }}</div>
                            </div>
                            <div class="kpi-icon icon-green"><i class="bi bi-check2-circle"></i></div>
                        </div>
                        <div class="text-muted small mt-3">Reviewed and rated</div>
                    </div>
                </div>
            </section>

            {{-- ================================================= --}}
            {{-- Layout Dual Column Block --}}
            {{-- ================================================= --}}
            <section class="row g-4">

                <!-- Left Side: Review Queue Column -->
                <div class="col-12 col-xl-8">
                    <div class="dashboard-card h-100 overflow-hidden d-flex flex-column">
                        <div
                            class="p-4 border-bottom d-flex justify-content-between align-items-center bg-white bg-opacity-40">
                            <div>
                                <h4 class="section-title mb-1">Review Queue</h4>
                                <div class="small text-muted">Student submissions waiting for review</div>
                            </div>
                            <span class="badge review-badge rounded-pill px-3 py-2 fs-7">{{ $stats['reviewing'] }}
                                waiting</span>
                        </div>

                        <div class="p-4 d-flex flex-column gap-3 flex-grow-1">
                            @forelse($reviewingTasks as $task)
                                <div class="submission-row">
                                    <div
                                        class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="student-avatar">
                                                {{ strtoupper(substr($task->user->name ?? 'U', 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                                    <h6 class="fw-bold text-dark mb-0">{{ $task->title }}</h6>
                                                    <span class="badge review-badge rounded-pill px-2.5 py-1"
                                                        style="font-size: 11px;">Needs Review</span>
                                                </div>
                                                <div class="small text-muted mt-1">
                                                    <i class="bi bi-person me-1"></i>
                                                    {{ $task->user->name ?? 'Unknown Student' }}
                                                    <span class="mx-2">•</span>
                                                    <i class="bi bi-clock me-1"></i>
                                                    {{ $task->updated_at->diffForHumans() }}
                                                </div>
                                            </div>
                                        </div>
                                        <a href="{{ route('admin.tasks.show', $task) }}"
                                            class="btn btn-dark rounded-pill px-4 fw-semibold shadow-sm btn-sm py-2">
                                            <i class="bi bi-eye me-2"></i> Review
                                        </a>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-5 my-auto">
                                    <div class="kpi-icon icon-green mx-auto mb-3"
                                        style="width: 56px; height: 56px; font-size: 24px;"><i
                                            class="bi bi-check2-all"></i></div>
                                    <h6 class="fw-bold text-dark">Review queue is empty</h6>
                                    <p class="small text-muted mb-0">There are no submissions waiting for review.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Right Side: Recent Activity Timeline -->
                <div class="col-12 col-xl-4">
                    <div class="dashboard-card h-100 overflow-hidden">
                        <div class="p-4 border-bottom bg-white bg-opacity-40">
                            <h4 class="section-title mb-1">Recent Tasks</h4>
                            <div class="small text-muted">Latest activity across tasks</div>
                        </div>

                        <div class="p-4">
                            @forelse($recentTasks->take(6) as $task)
                                <div class="activity-line">
                                    @php
                                        $dotColor =
                                            $task->status === 'completed'
                                                ? '#10b981'
                                                : ($task->status === 'reviewing'
                                                    ? '#f59e0b'
                                                    : '#6366f1');
                                    @endphp
                                    <span class="activity-dot"
                                        style="box-shadow: 0 0 0 2px {{ $dotColor }}; background: {{ $dotColor }};"></span>

                                    <div class="fw-bold small text-dark">{{ $task->title }}</div>
                                    <div class="text-muted small mt-0.5">{{ $task->user->name ?? 'Unknown Student' }}
                                    </div>
                                    <div class="text-muted mt-1" style="font-size:11px;"><i
                                            class="bi bi-clock me-1"></i> {{ $task->created_at->diffForHumans() }}
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-5 text-muted small mb-0">No tasks available.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </section>

            {{-- ================================================= --}}
            {{-- Data Table Overview Grid --}}
            {{-- ================================================= --}}
            <section class="dashboard-card mt-4 overflow-hidden border-0">
                <div class="p-4 border-bottom bg-white bg-opacity-40">
                    <h4 class="section-title mb-1">Latest Assigned Tasks</h4>
                    <div class="small text-muted">Overview of recently created tasks</div>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light bg-opacity-50">
                            <tr>
                                <th class="ps-4 py-3 text-secondary fw-semibold small">Task</th>
                                <th class="text-secondary fw-semibold small">Student</th>
                                <th class="text-secondary fw-semibold small">Status</th>
                                <th class="text-secondary fw-semibold small">Rating</th>
                                <th class="text-secondary fw-semibold small">Created</th>
                                <th class="text-end pe-4 text-secondary fw-semibold small">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentTasks as $task)
                                <tr>
                                    <td class="ps-4 py-3">
                                        <div class="fw-bold text-dark">{{ $task->title }}</div>
                                        <div class="small text-muted">Task #{{ $task->id }}</div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="student-avatar"
                                                style="width:32px; height:32px; border-radius:10px; font-size:11px;">
                                                {{ strtoupper(substr($task->user->name ?? 'U', 0, 1)) }}
                                            </div>
                                            <span
                                                class="small fw-semibold text-secondary">{{ $task->user->name ?? 'Unknown' }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        @if ($task->status === 'pending')
                                            <span class="badge pending-badge rounded-pill px-3 py-1.5">Waiting
                                                Submission</span>
                                        @elseif($task->status === 'reviewing')
                                            <span class="badge review-badge rounded-pill px-3 py-1.5">Needs
                                                Review</span>
                                        @elseif($task->status === 'completed')
                                            <span
                                                class="badge completed-badge rounded-pill px-3 py-1.5">Completed</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($task->status === 'completed')
                                            <strong class="text-dark">{{ number_format($task->rating, 1) }}</strong>
                                            <span class="text-muted small">/ 10</span>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td class="small text-muted">{{ $task->created_at->format('d M Y') }}</td>
                                    <td class="text-end pe-4">
                                        <div class="d-flex justify-content-end gap-2">

                                            {{-- Review / View --}}
                                            @if ($task->status === 'reviewing')
                                                <a href="{{ route('admin.tasks.show', $task) }}"
                                                    class="btn btn-sm btn-dark rounded-pill px-3">
                                                    <i class="bi bi-eye me-1"></i>
                                                    Review
                                                </a>
                                            @elseif ($task->status === 'completed')
                                                <a href="{{ route('admin.tasks.show', $task) }}"
                                                    class="btn btn-sm btn-outline-dark rounded-pill px-3">
                                                    <i class="bi bi-eye me-1"></i>
                                                    View
                                                </a>
                                            @endif


                                            {{-- Edit --}}
                                            @if ($task->status === 'pending')
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-primary rounded-pill px-3"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editTaskModal{{ $task->id }}">

                                                    <i class="bi bi-pencil me-1"></i>
                                                    Edit
                                                </button>
                                            @endif


                                            {{-- Delete --}}
                                            <form action="{{ route('admin.tasks.destroy', $task) }}" method="POST"
                                                onsubmit="return confirm('هل أنت متأكد من حذف التاسك؟')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                                    <i class="bi bi-trash me-1"></i>
                                                    Delete
                                                </button>

                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted small">No tasks found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                </div>
            </section>

        </div>
    </div>

    {{-- ========================================================= --}}
    {{-- MODAL COMPONENT: CREATE TASK --}}
    {{-- ========================================================= --}}
    <div class="modal fade" id="createTaskModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content overflow-hidden">
                <form action="{{ route('admin.tasks.store') }}" method="POST">
                    @csrf

                    <div class="modal-header border-0 px-4 pt-4">
                        <div>
                            <h4 class="fw-bold mb-1 text-dark">Create New Task</h4>
                            <p class="small text-muted mb-0">Assign a new task to a student.</p>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>

                    <div class="modal-body px-4 py-3">
                        <!-- Student input select -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-secondary">Student</label>
                            <select name="user_id" class="form-select" required>
                                <option value="">Select student</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}" @selected(old('user_id') == $user->id)>
                                        {{ $user->name }} — {{ $user->email }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Task title input text -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-secondary">Task Title</label>
                            <input type="text" name="title" class="form-control" value="{{ old('title') }}"
                                placeholder="Example: Build Laravel Authentication API" required>
                        </div>

                        <!-- Task description textarea -->
                        <div class="mb-2">
                            <label class="form-label fw-semibold small text-secondary">Description</label>
                            <textarea name="description" class="form-control" placeholder="Write the task requirements..." required>{{ old('description') }}</textarea>
                        </div>
                    </div>

                    <div class="modal-footer border-0 px-4 pb-4 pt-2">
                        <button type="button" class="btn btn-light rounded-pill px-4 fw-semibold"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-gradient rounded-pill px-4 fw-semibold">
                            <i class="bi bi-plus-lg me-2"></i> Create Task
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 Bundle Package Scripts CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @if ($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const modalElement = document.getElementById('createTaskModal');
                const modal = new bootstrap.Modal(modalElement);
                modal.show();
            });
        </script>
    @endif

    @foreach ($recentTasks as $task)
        @if ($task->status === 'pending')
            <div class="modal fade" id="editTaskModal{{ $task->id }}" tabindex="-1">

                <div class="modal-dialog modal-dialog-centered">

                    <div class="modal-content">

                        <form action="{{ route('admin.tasks.update', $task) }}" method="POST">

                            @csrf
                            @method('PUT')

                            <div class="modal-header border-0 px-4 pt-4">

                                <div>
                                    <h4 class="fw-bold mb-1">
                                        Edit Task
                                    </h4>

                                    <p class="text-muted small mb-0">
                                        Task #{{ $task->id }}
                                    </p>
                                </div>

                                <button type="button" class="btn-close" data-bs-dismiss="modal">
                                </button>

                            </div>


                            <div class="modal-body px-4">

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">
                                        Student
                                    </label>

                                    <select name="user_id" class="form-select" required>

                                        @foreach ($users as $user)
                                            <option value="{{ $user->id }}" @selected($task->user_id === $user->id)>

                                                {{ $user->name }}

                                            </option>
                                        @endforeach

                                    </select>
                                </div>


                                <div class="mb-3">
                                    <label class="form-label fw-semibold">
                                        Title
                                    </label>

                                    <input type="text" name="title" class="form-control"
                                        value="{{ $task->title }}" required>
                                </div>


                                <div class="mb-3">
                                    <label class="form-label fw-semibold">
                                        Description
                                    </label>

                                    <textarea name="description" class="form-control" rows="5" required>{{ $task->description }}</textarea>
                                </div>

                            </div>


                            <div class="modal-footer border-0 px-4 pb-4">

                                <button type="button" class="btn btn-light rounded-pill px-4"
                                    data-bs-dismiss="modal">
                                    Cancel
                                </button>

                                <button type="submit" class="btn btn-gradient rounded-pill px-4">
                                    Save Changes
                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>
        @endif
    @endforeach
</body>

</html>
