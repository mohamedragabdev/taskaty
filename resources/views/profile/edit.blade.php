<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Settings</title>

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
            --coral: #fb7775;
            --primary-grad: linear-gradient(135deg, var(--primary), var(--purple));
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--page-bg) !important;
            color: #0f172a;
        }

        .profile-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: 24px;
            box-shadow: 0 8px 30px rgba(40, 44, 70, 0.03);
            padding: 32px;
        }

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

        .btn-gradient {
            border: 0;
            color: #fff !important;
            background: var(--primary-grad);
            box-shadow: 0 8px 20px rgba(99, 102, 241, 0.15);
            transition: all 0.2s ease;
        }

        .btn-gradient:hover {
            opacity: 0.95;
            transform: translateY(-1px);
        }

        .btn-danger-custom {
            border: 0;
            color: #fff !important;
            background: var(--coral);
            box-shadow: 0 8px 20px rgba(251, 119, 117, 0.2);
            transition: all 0.2s ease;
        }

        .btn-danger-custom:hover {
            opacity: 0.95;
            transform: translateY(-1px);
        }

        .modal-content {
            border: 0;
            border-radius: 24px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>

    <div class="glow-wrapper py-5">
        <div class="glow-1"></div>

        <div class="container position-relative" style="max-width: 850px; z-index: 10;">

            <header class="d-flex justify-content-between align-items-center mb-5">
                <div>
                    <h2 class="fw-extrabold text-dark tracking-tight mb-1" style="font-weight: 800;">Account Settings
                    </h2>
                    <p class="text-muted small mb-0">Manage your profile details, security, and preferences.</p>
                </div>
                <a href="{{ route('user-dashboard') }}"
                    class="btn btn-outline-dark rounded-pill px-4 fw-semibold shadow-sm btn-sm py-2">
                    <i class="bi bi-arrow-left me-2"></i> Dashboard
                </a>
            </header>

            <div class="d-flex flex-column gap-4">
                <!-- Update Info Form -->
                <div class="profile-card">
                    @include('profile.partials.update-profile-information-form')
                </div>

                <!-- Update Password Form -->
                <div class="profile-card">
                    @include('profile.partials.update-password-form')
                </div>

                <!-- Delete Account Card -->
                <div class="profile-card border border-danger border-opacity-10"
                    style="background: rgba(255, 241, 241, 0.3);">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- سكريبت لتثبيت الـ Modal لو رجع بأخطاء في الباسورد عند الحذف -->
    @if ($errors->userDeletion->isNotEmpty())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const deleteModal = new bootstrap.Modal(document.getElementById('confirmUserDeletionModal'));
                deleteModal.show();
            });
        </script>
    @endif
</body>

</html>
