<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Submission</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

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

        /* Glassmorphic Cards */
        .review-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: 24px;
            box-shadow: 0 8px 30px rgba(40, 44, 70, 0.03);
        }

        /* Ambient Glow Backgrounds */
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
            background: rgba(99, 102, 241, 0.04);
            filter: blur(120px);
            pointer-events: none;
        }

        .glow-2 {
            position: absolute;
            bottom: 10%;
            right: -5%;
            width: 50%;
            height: 50%;
            background: rgba(168, 85, 247, 0.04);
            filter: blur(130px);
            pointer-events: none;
        }

        /* Pro Code Box Editor Visuals */
        .code-box {
            background: #1e1e2f;
            border: 1px solid rgba(255, 255, 255, 0.05) !important;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
        }

        .code-header {
            min-height: 54px;
            padding: 0 24px;
            background: rgba(0, 0, 0, 0.2);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            color: #fff;
        }

        .code-body {
            max-height: 650px;
            overflow: auto;
            padding: 24px;
        }

        .code-body pre {
            margin: 0;
        }

        .code-body code {
            font-family: "JetBrains Mono", "Fira Code", monospace;
            font-size: 14px;
            line-height: 1.7;
            color: #e2e8f0;
            white-space: pre-wrap;
            word-break: break-all;
        }

        /* Custom Scrollbar for Code Box */
        .code-body::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        .code-body::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.01);
        }

        .code-body::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 4px;
        }

        .code-body::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        /* Avatars & Badges */
        .student-avatar {
            width: 52px;
            height: 52px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--primary-grad);
            color: #fff;
            font-size: 18px;
            font-weight: 700;
        }

        .info-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 16px;
        }

        .status-reviewing {
            color: #d97706;
            background: rgba(245, 158, 11, 0.08);
            font-weight: 600;
        }

        .status-completed {
            color: #059669;
            background: rgba(16, 185, 129, 0.08);
            font-weight: 600;
        }

        /* Rating Interface Interactive Elements */
        .rating-button {
            width: 44px;
            height: 44px;
            border: 1px solid #e2e8f0;
            background: #fff;
            border-radius: 12px;
            font-weight: 700;
            color: #64748b;
            transition: all 0.2s ease;
        }

        .rating-button:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: rgba(99, 102, 241, 0.02);
        }

        .rating-button.active {
            border-color: transparent;
            background: var(--primary-grad);
            color: #fff;
            box-shadow: 0 8px 15px rgba(99, 102, 241, 0.25);
        }

        /* Forms Elements styling */
        .form-control {
            min-height: 48px;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
        }

        .form-control:focus {
            border-color: var(--primary);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }

        textarea.form-control {
            min-height: 150px;
        }

        .btn-review {
            border: 0;
            color: #fff !important;
            background: var(--primary-grad);
            box-shadow: 0 8px 20px rgba(99, 102, 241, 0.2);
            transition: all 0.2s ease;
        }

        .btn-review:hover {
            opacity: 0.95;
            transform: translateY(-1px);
            box-shadow: 0 10px 22px rgba(99, 102, 241, 0.3);
        }

        .sticky-review {
            position: sticky;
            top: 24px;
        }
    </style>
</head>

<body>

    <div class="glow-wrapper py-5">
        <div class="glow-1"></div>
        <div class="glow-2"></div>

        <div class="container-fluid px-3 px-lg-5 position-relative" style="max-width: 1440px; z-index: 10;">

            {{-- ================================================= --}}
            {{-- Action Header Navigation Bar --}}
            {{-- ================================================= --}}
            <header class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-extrabold text-dark tracking-tight mb-1" style="font-weight: 800;">Review Submission
                    </h2>
                    <p class="text-muted small mb-0">{{ $task->title }} — {{ $task->user->name }}</p>
                </div>
                <a href="{{ route('dashboard') }}"
                    class="btn btn-outline-dark rounded-pill px-4 fw-semibold shadow-sm btn-sm py-2">
                    <i class="bi bi-arrow-left me-2"></i> Dashboard
                </a>
            </header>

            {{-- ================================================= --}}
            {{-- Flash Alert Notification Blocks --}}
            {{-- ================================================= --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 p-3 mb-4 shadow-sm"
                    role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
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
            {{-- Core Dashboard Layout Workspace Matrix --}}
            {{-- ================================================= --}}
            <div class="row g-4">

                {{-- Left Workspace Column Pane (Task Data & File Preview) --}}
                <div class="col-12 col-xl-8">

                    <div class="review-card p-4 mb-4">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-3">
                            <div>
                                <span class="text-muted font-monospace small tracking-wider d-block mb-1">TASK
                                    #{{ $task->id }}</span>
                                <h3 class="fw-bold text-dark mb-2">{{ $task->title }}</h3>
                                <p class="text-secondary mb-0 lh-base" style="font-size: 15px;">{{ $task->description }}
                                </p>
                            </div>
                            <div class="flex-shrink-0">
                                @if ($task->status === 'reviewing')
                                    <span class="badge status-reviewing rounded-pill px-3 py-2"><i
                                            class="bi bi-search me-1"></i> Needs Review</span>
                                @else
                                    <span class="badge status-completed rounded-pill px-3 py-2"><i
                                            class="bi bi-check-circle me-1"></i> Completed</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="review-card p-3">
                        @if ($fileInfo && $fileInfo['previewable'])
                            <div class="code-box">
                                <div class="code-header d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="d-inline-block rounded-circle"
                                            style="width: 10px; height: 10px; background: #fb7775;"></span>
                                        <span class="d-inline-block rounded-circle"
                                            style="width: 10px; height: 10px; background: #f59e0b;"></span>
                                        <span class="d-inline-block rounded-circle"
                                            style="width: 10px; height: 10px; background: #10b981;"></span>
                                        <strong
                                            class="text-white-50 small font-monospace ms-2">{{ $fileInfo['name'] }}</strong>
                                    </div>
                                    <span class="badge font-monospace text-uppercase"
                                        style="background: rgba(99, 102, 241, 0.15); color: #8b5cf6; border: 1px solid rgba(139, 92, 246, 0.2);">
                                        {{ $fileInfo['extension'] }}
                                    </span>
                                </div>
                                <div class="code-body">
                                    <pre><code dir="ltr">{{ $fileContent }}</code></pre>
                                </div>
                            </div>
                        @elseif($fileInfo)
                            <div class="text-center py-5">
                                <div class="rounded-circle bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center mx-auto mb-3"
                                    style="width: 64px; height: 64px;">
                                    <i class="bi bi-file-earmark-zip fs-2"></i>
                                </div>
                                <h5 class="fw-bold text-dark">Preview not available</h5>
                                <p class="text-muted small mb-4">This file type cannot be displayed directly inside the
                                    dashboard viewport window.</p>
                                <a href="{{ route('admin.tasks.download', $task) }}"
                                    class="btn btn-dark rounded-pill px-4 fw-semibold shadow-sm">
                                    <i class="bi bi-download me-2"></i> Download File
                                </a>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <div class="rounded-circle bg-secondary bg-opacity-10 text-secondary d-flex align-items-center justify-content-center mx-auto mb-3"
                                    style="width: 64px; height: 64px;">
                                    <i class="bi bi-inbox fs-2"></i>
                                </div>
                                <h5 class="fw-bold text-muted mb-0">No submission file uploaded</h5>
                            </div>
                        @endif
                    </div>

                </div>

                {{-- Right Segment Sidebar Panel (Student Profile Block & Review Actions Form) --}}
                <div class="col-12 col-xl-4">
                    <div class="sticky-review d-flex flex-column gap-4">

                        <div class="review-card p-4">
                            <h5 class="fw-bold text-dark mb-4">Student Profile</h5>
                            <div class="d-flex align-items-center gap-3">
                                <div class="student-avatar">
                                    {{ strtoupper(substr($task->user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-bold text-dark mb-0">{{ $task->user->name }}</div>
                                    <div class="text-muted small text-break">{{ $task->user->email }}</div>
                                </div>
                            </div>

                            <hr class="my-4 opacity-10">

                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="info-box h-100">
                                        <span class="text-muted small d-block">Submitted</span>
                                        <div class="fw-bold small text-dark mt-1">
                                            {{ $task->updated_at->diffForHumans() }}</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="info-box h-100">
                                        <span class="text-muted small d-block">File Type</span>
                                        <div class="fw-bold small text-dark mt-1 font-monospace">
                                            {{ strtoupper($fileInfo['extension'] ?? 'N/A') }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="review-card p-4">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div>
                                    <h5 class="fw-bold text-dark mb-1">Evaluation</h5>
                                    <div class="small text-muted">Rate and provide feedback metrics</div>
                                </div>
                                <div class="rounded-3 bg-warning bg-opacity-10 text-warning p-2 d-flex"><i
                                        class="bi bi-star-fill fs-5"></i></div>
                            </div>

                            @if ($task->status === 'reviewing')
                                <form action="{{ route('admin.tasks.review', $task) }}" method="POST"
                                    id="reviewForm">
                                    @csrf

                                    <div class="mb-4">
                                        <label class="form-label fw-semibold small text-secondary mb-1">Rating
                                            Score</label>
                                        <div class="text-muted small mb-3">Choose an analytical performance level
                                            classification mark score from 1 to 10</div>

                                        <input type="hidden" name="rating" id="ratingInput"
                                            value="{{ old('rating') }}">

                                        <div class="d-flex flex-wrap gap-2 justify-content-between">
                                            @for ($i = 1; $i <= 10; $i++)
                                                <button type="button"
                                                    class="rating-button flex-fill {{ old('rating') == $i ? 'active' : '' }}"
                                                    data-rating="{{ $i }}">
                                                    {{ $i }}
                                                </button>
                                            @endfor
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <label for="admin_comment"
                                            class="form-label fw-semibold small text-secondary mb-1">Admin Feedback
                                            Comments</label>
                                        <textarea name="admin_comment" id="admin_comment" class="form-control p-3"
                                            placeholder="Write structured constructive requirements guidelines suggestions notes details info about submission quality..."
                                            required>{{ old('admin_comment') }}</textarea>
                                    </div>

                                    <button type="submit" class="btn btn-review w-100 rounded-pill py-3 fw-semibold">
                                        <i class="bi bi-check2-circle me-2"></i> Complete Review Process
                                    </button>
                                </form>
                            @elseif($task->status === 'completed')
                                <div class="info-box mb-3 border-0 bg-success bg-opacity-5 text-success">
                                    <span class="text-success text-opacity-70 small fw-semibold d-block">Final
                                        Performance Rating Mark Score</span>
                                    <div class="display-5 fw-extrabold mt-2 text-success" style="font-weight: 800;">
                                        {{ number_format($task->rating, 1) }}
                                        <span class="fs-6 text-success text-opacity-50 fw-normal">/ 10</span>
                                    </div>
                                </div>

                                <div class="info-box bg-light border-0">
                                    <span class="text-muted small fw-semibold d-block mb-2">Stored Admin Performance
                                        Feedback Comment Log</span>
                                    <p class="mb-0 text-secondary small lh-base" style="white-space: pre-line;">
                                        {{ $task->admin_comment }}</p>
                                </div>
                            @endif
                        </div>

                    </div>
                </div>

            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const buttons = document.querySelectorAll('.rating-button');
            const input = document.getElementById('ratingInput');

            buttons.forEach(function(button) {
                button.addEventListener('click', function(e) {
                    // تمنع الزرار إنه يبعت الفورم فوراً
                    e.preventDefault();

                    // تشيل كلاس الـ active من باقي الأزرار
                    buttons.forEach(function(item) {
                        item.classList.remove('active');
                    });

                    // تضيف الـ active للزرار اللي اتداس عليه
                    this.classList.add('active');

                    // تحط القيمة جوة الـ input المخفي
                    input.value = this.dataset.rating;
                });
            });
        });
    </script>
</body>

</html>
