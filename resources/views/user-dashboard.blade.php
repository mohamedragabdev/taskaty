<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">



    <style>
        :root {
            --bg-body: #f8fafc;
            --sidebar-width: 260px;
            --primary-grad: linear-gradient(135deg, #4f46e5, #9333ea);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-body);
            color: #0f172a;
            overflow-x: hidden;
        }

        /* Modern Glassmorphism Styling */
        .bg-glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(226, 232, 240, 0.8);
        }

        /* Subtle Glow Effects */
        .glow-bg-1 {
            position: absolute;
            top: -10%;
            left: -10%;
            width: 50%;
            height: 50%;
            background: rgba(99, 102, 241, 0.04);
            filter: blur(130px);
            pointer-events: none;
            z-index: 0;
        }

        .glow-bg-2 {
            position: absolute;
            bottom: 10%;
            right: -10%;
            width: 50%;
            height: 50%;
            background: rgba(168, 85, 247, 0.04);
            filter: blur(130px);
            pointer-events: none;
            z-index: 0;
        }

        /* Layout Architecture */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            right: 0;
            z-index: 100;
            padding: 1.5rem;
            border-left: 1px solid rgba(226, 232, 240, 0.8);
            background: #fff;
        }

        .main-wrapper {
            margin-right: var(--sidebar-width);
            padding: 2rem;
            min-height: 100vh;
            position: relative;
        }

        /* Navigation Links */
        .nav-link-custom {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            color: #64748b;
            font-weight: 500;
            border-radius: 0.75rem;
            text-decoration: none;
            transition: all 0.2s ease;
            margin-bottom: 0.25rem;
        }

        .nav-link-custom:hover,
        .nav-link-custom.active {
            color: #4f46e5;
            background-color: rgba(99, 102, 241, 0.06);
        }

        /* Cards & Buttons */
        .btn-grad {
            background: var(--primary-grad);
            color: white !important;
            border: none;
            box-shadow: 0 10px 20px rgba(99, 102, 241, 0.2);
            transition: all 0.2s ease;
        }

        .btn-grad:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 22px rgba(99, 102, 241, 0.3);
        }

        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .hover-lift:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05) !important;
        }

        /* Media Queries Responsive Design Fixes */
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(100%);
                transition: transform 0.3s ease;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-wrapper {
                margin-right: 0;
                padding: 1rem;
            }
        }

        @media (max-width: 575.98px) {
            .task-action-wrapper {
                width: 100%;
                justify-content: flex-end;
                margin-top: 0.75rem;
            }

            .task-item-container {
                flex-direction: column !important;
                align-items: flex-start !important;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar d-flex flex-column justify-content-between">
        <div>
            <div class="d-flex align-items-center  gap-2 mb-4 px-2">
                <div class="rounded-3 bg-grad text-white d-flex align-items-center justify-content-center"
                    style="width: 36px; height: 36px; background: var(--primary-grad);">
                    <span class="fw-bold">S</span>
                </div>
                <h5 class="fw-bold mb-0 tracking-tight">{{ auth()->user()->name }},{{ auth()->user()->id }}</h5>

            </div>
        </div>
        <div>

        </div>
        <div>

            <div class="p-2 bg-light rounded-4 d-flex align-items-center gap-3">
                <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100&auto=format&fit=crop&q=80"
                    class="rounded-circle" width="40" height="40" alt="Avatar">
                <div class="overflow-hidden">
                    <a href="{{ route('profile.edit') }}" style="text-decoration: none">
                        <h6 class="fw-semibold small text-truncate mb-0">{{ auth()->user()->name ?? 'user ' }}</h6>
                        <span class="text-muted" style="font-size: 0.75rem;">طالب</span>
                    </a>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="mt-2 p-2 bg-light rounded-4 d-flex align-items-center gap-3">LogOut</button>
            </form>
        </div>
    </aside>

    <div class="main-wrapper">
        <div class="glow-bg-1"></div>
        <div class="glow-bg-2"></div>

        <!-- Header -->
        <header class="row align-items-center justify-content-between g-3 mb-4 position-relative" style="z-index: 10;">
            <div class="col-12 col-sm-auto">
                <h1 class="fw-bold h2 tracking-tight mb-1">لوحة التحكم</h1>
                <p class="text-muted small mb-0 d-flex align-items-center gap-2">
                    <span class="d-inline-block rounded-circle bg-success spinner-grow spinner-grow-sm"
                        style="width: 8px; height: 8px; animation-duration: 1.5s;"></span>
                    أهلاً بك مجدداً، <span class="fw-semibold text-dark">{{ auth()->user()->name ?? 'user' }}</span>
                </p>
            </div>
        </header>

        <!-- Stats Grid -->
        <section class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3 g-md-4 mb-4 position-relative"
            style="z-index: 10;">
            <div class="col">
                <div class="card h-100 rounded-4 p-4 bg-glass shadow-sm hover-lift">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-uppercase tracking-wider text-muted fw-semibold mb-1"
                                style="font-size: 0.75rem;">إجمالي المهام</p>
                            <h3 class="fw-bold mb-0">{{ $stats['total'] }}</h3>
                        </div>
                        <div class="rounded-3 d-flex align-items-center justify-content-center text-primary"
                            style="width: 48px; height: 48px; background-color: rgba(99, 102, 241, 0.1);">
                            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414A1 1 0 0119 9.414V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 rounded-4 p-4 bg-glass shadow-sm hover-lift">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-uppercase tracking-wider text-muted fw-semibold mb-1"
                                style="font-size: 0.75rem;">قيد المراجعة</p>
                            <h3 class="fw-bold mb-0">{{ $stats['pending'] }}</h3>
                        </div>
                        <div class="rounded-3 d-flex align-items-center justify-content-center text-warning"
                            style="width: 48px; height: 48px; background-color: rgba(245, 158, 11, 0.1);">
                            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 rounded-4 p-4 bg-glass shadow-sm hover-lift">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-uppercase tracking-wider text-muted fw-semibold mb-1"
                                style="font-size: 0.75rem;">المكتملة</p>
                            <h3 class="fw-bold mb-0">{{ $stats['completed'] }}</h3>
                        </div>
                        <div class="rounded-3 d-flex align-items-center justify-content-center text-success"
                            style="width: 48px; height: 48px; background-color: rgba(16, 185, 129, 0.1);">
                            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 rounded-4 p-4 bg-glass shadow-sm hover-lift">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-uppercase tracking-wider text-muted fw-semibold mb-1"
                                style="font-size: 0.75rem;">متوسط التقييم</p>
                            <div class="d-flex align-items-baseline gap-1">
                                <h3 class="fw-bold mb-0">{{ number_format($stats['average_rating'], 1) }}</h3>
                                <span class="text-muted small fw-semibold">/ 10</span>
                            </div>
                        </div>
                        <div class="rounded-3 d-flex align-items-center justify-content-center text-info"
                            style="width: 48px; height: 48px; background-color: rgba(168, 85, 247, 0.1);">
                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20"
                                style="color: #a855f7;">
                                <path
                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.783.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.718c-.783-.57-.38-1.81.588-1.81H7.03a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Main Content (Tasks + Feedback Grid) -->
        <div class="row g-4 mb-4 position-relative" style="z-index: 10;">
            <!-- Recent Tasks List -->
            <div class="col-12 col-xl-8">
                <div class="card border-0 rounded-4 bg-glass shadow-sm overflow-hidden h-100">
                    <div
                        class="px-4 py-3 border-bottom d-flex align-items-center justify-content-between bg-white bg-opacity-40">
                        <div>
                            <h5 class="fw-bold mb-0">آخر المهام المقدمة</h5>
                            <p class="text-muted small mb-0">متابعة حالة المهام الحالية</p>
                        </div>
                        <a href="{{ route('tasks.index') }}"
                            class="text-decoration-none small fw-semibold text-primary d-inline-flex align-items-center gap-1">عرض
                            الكل</a>
                    </div>

                    <div class="list-group list-group-flush">
                        @if ($errors->any())
                            <div class="alert alert-danger p-1 mb-0 small">
                                @foreach ($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        @endif
                        @forelse($recentTasks as $task)
                            <div class="list-group-item p-3 p-sm-4 bg-transparent border-light-subtle">
                                <div
                                    class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 task-item-container">
                                    <div class="d-flex align-items-start gap-3">
                                        <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                                            style="width:44px;height:44px;
                                            background-color:{{ $task->status === 'completed' ? 'rgba(16,185,129,.1)' : 'rgba(99,102,241,.1)' }};
                                            color:{{ $task->status === 'completed' ? '#10b981' : '#6366f1' }};">
                                            @if ($task->status === 'completed')
                                                <svg width="20" height="20" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            @else
                                                <svg width="20" height="20" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                                </svg>
                                            @endif
                                        </div>

                                        <div>
                                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                                <h6 class="fw-bold mb-0">{{ $task->title }} :</h6>
                                                <p class="fw-semibold text-secondary mb-0 small">
                                                    {{ $task->description }}</p>

                                                @if ($task->status === 'completed')
                                                    <span class="badge rounded-1"
                                                        style="background-color:rgba(168,85,247,.1);color:#a855f7;">
                                                        {{ number_format($task->rating, 1) }} / 10
                                                    </span>
                                                @endif
                                            </div>

                                            <p class="text-muted small mb-0 mt-1">
                                                تم الرفع {{ $task->created_at->diffForHumans() }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center gap-2 task-action-wrapper">


                                        @if ($task->status === 'pending')
                                            <form action="{{ route('tasks.submit', $task) }}" method="POST"
                                                enctype="multipart/form-data" class="d-flex align-items-center gap-2">
                                                @csrf
                                                <input type="file" name="file" id="file-{{ $task->id }}"
                                                    class="d-none" required>

                                                <label for="file-{{ $task->id }}"
                                                    class="btn btn-sm btn-outline-primary rounded-pill px-3 mb-0">
                                                    اختر الملف
                                                </label>

                                                <button type="submit" class="btn btn-sm btn-grad rounded-pill px-3">
                                                    رفع الحل
                                                </button>
                                            </form>
                                        @elseif($task->status === 'reviewing')
                                            <span class="badge rounded-pill px-3 py-2 fw-semibold"
                                                style="background-color: rgba(245,158,11,.1); color: #d97706;"
                                                id="status-{{ $task->id }}">
                                                {{ $task->status }}
                                            </span>
                                        @elseif($task->status === 'completed')
                                            <div class="text-end">
                                                <span class="badge rounded-pill px-3 py-2 fw-semibold"
                                                    style="background-color: rgba(16,185,129,.1); color: #059669;"
                                                    id="status-{{ $task->id }}">
                                                    {{ $task->status }}

                                                </span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="p-5 text-center">
                                <h6 class="fw-bold">لا توجد مهام حتى الآن</h6>
                                <p class="text-muted small mb-0">المهام التي ترفعها ستظهر هنا.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Feedback Sidebar Section -->
            <div class="col-12 col-xl-4">
                <div class="card border-0 rounded-4 bg-glass shadow-sm h-100">
                    <div class="px-4 py-3 border-bottom bg-white bg-opacity-40">
                        <h5 class="fw-bold mb-0">ملاحظات المراجعة</h5>
                        <p class="text-muted small mb-0">آخر التعليقات الواردة من الإدارة</p>
                    </div>
                    <div class="p-4 d-flex flex-column gap-4">
                        @forelse($feedbacks as $feedback)
                            <div>
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="fw-bold small">Task #{{ $feedback->id }}</span>
                                    <span class="text-muted small">{{ $feedback->updated_at->diffForHumans() }}</span>
                                </div>

                                <div class="p-3 rounded-3 bg-light border position-relative pt-4">
                                    <span
                                        class="position-absolute top-0 start-0 translate-middle-y ms-3 badge rounded-2"
                                        style="background-color:rgba(99,102,241,.1);color:#6366f1;font-size:10px;">
                                        المراجع
                                    </span>

                                    <p class="small text-secondary mb-0 lh-base">
                                        {{ $feedback->admin_comment }}
                                    </p>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4">
                                <p class="text-muted small mb-0">لا توجد ملاحظات من الإدارة حتى الآن.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Overall Progress Section -->
        <section class="row position-relative" style="z-index: 10;">
            <div class="col-12">
                <div class="card border-0 rounded-4 p-4 bg-glass shadow-sm">
                    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-4">
                        <div>
                            <p class="text-uppercase tracking-wider text-muted fw-semibold mb-1"
                                style="font-size: 0.75rem;">معدل الإنجاز العام</p>
                            <h5 class="fw-bold tracking-tight mb-1">التقدم المحرز في الربع الحالي</h5>
                            <p class="text-muted small mb-0">تمت مراجعة <span
                                    class="fw-semibold text-dark">{{ $stats['completed'] }}</span> من أصل <span
                                    class="fw-semibold text-dark">{{ $stats['total'] }}</span> طلب مرفوع.</p>
                        </div>
                        <div class="w-100" style="max-width: 400px;">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="text-muted small fw-semibold">نسبة النجاح</span>
                                <span class="fw-bold text-primary">{{ $stats['completion_rate'] }}%</span>
                            </div>
                            <div class="progress rounded-pill shadow-sm"
                                style="height: 10px; background-color: rgba(0,0,0,0.05);">
                                <div class="progress-bar rounded-pill bg-grad border-0" role="progressbar"
                                    style="width: {{ $stats['completion_rate'] }}%; background: var(--primary-grad);">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        window.userId = @json(auth()->id());
    </script>
    @vite('resources/js/status.js');
</body>

</html>
