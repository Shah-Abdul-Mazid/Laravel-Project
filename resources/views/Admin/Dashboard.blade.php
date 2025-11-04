<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>User Dashboard | Laravel 11</title>

    <!-- Bootstrap 5 + Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --primary: #4361ee;
            --success: #2ecc71;
            --warning: #f1c40f;
            --danger: #e74c3c;
            --dark: #1a1a2e;
            --light: #f8f9fa;
            --sidebar: #16213e;
            --sidebar-hover: #0f3460;
        }

        body {
            background: #f0f2f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            width: 280px;
            background: var(--sidebar);
            color: white;
            padding: 1.5rem 0;
            box-shadow: 4px 0 15px rgba(0,0,0,0.1);
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .sidebar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            padding: 0 1.5rem;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .sidebar-nav .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 0.75rem 1.5rem;
            border-radius: 0;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .sidebar-nav .nav-link:hover,
        .sidebar-nav .nav-link.active {
            background: var(--sidebar-hover);
            color: white;
        }

        .sidebar-nav .nav-link i {
            font-size: 1.2rem;
        }

        /* Main Content */
        .main-content {
            margin-left: 280px;
            padding: 2rem;
            min-height: 100vh;
        }

        @media (max-width: 992px) {
            .sidebar {
                width: 80px;
                padding: 1rem 0;
            }
            .sidebar-brand span,
            .sidebar-nav .nav-link span {
                display: none;
            }
            .main-content {
                margin-left: 80px;
            }
        }

        /* Cards */
        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            border: none;
        }

        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 16px 35px rgba(0,0,0,0.15);
        }

        .stat-icon {
            width: 55px;
            height: 55px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            color: white;
        }

        /* Glass Card */
        .glass-card {
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            padding: 1.5rem;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
        }

        /* Chart Container */
        .chart-container {
            position: relative;
            height: 300px;
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        }

        /* Top Bar */
        .top-bar {
            background: white;
            padding: 1rem 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border-radius: 16px;
            margin-bottom: 1.5rem;
        }

        .admin-avatar {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid var(--primary);
        }

        .logout-btn {
            background: var(--danger);
            border: none;
            border-radius: 50px;
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }

        .logout-btn:hover {
            background: #c0392b;
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="sidebar-brand">
        <i class="bi bi-shield-lock"></i>
        <span>user Panel</span>
    </div>
    <nav class="sidebar-nav">
        <a href="{{ route('account.dashboard') }}" class="nav-link active">
            <i class="bi bi-speedometer2"></i>
            <span>Dashboard</span>
        </a>
        <a href="#" class="nav-link">
            <i class="bi bi-people"></i>
            <span>Users</span>
        </a>
        <a href="#" class="nav-link">
            <i class="bi bi-bar-chart-line"></i>
            <span>Reports</span>
        </a>
        <a href="#" class="nav-link">
            <i class="bi bi-gear"></i>
            <span>Settings</span>
        </a>
    </nav>
</div>

<div class="main-content">

    <!-- Top Bar -->
    <div class="top-bar d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h3 class="mb-0 fw-bold text-dark">
                <i class="bi bi-person-badge me-2"></i>
                Welcome, {{ Auth::guard('admin')->user()->name }}
            </h3>
            <small class="text-muted">Last login: {{ Auth::guard('admin')->user()->last_login_at?->diffForHumans() ?? 'Just now' }}</small>
        </div>
        <div class="d-flex align-items-center gap-3">
            @if(Auth::guard('admin')->user()->profile_picture)
                <img src="{{ asset('storage/' . Auth::guard('admin')->user()->profile_picture) }}" alt="Admin" class="admin-avatar">
            @else
                <div class="admin-avatar bg-primary text-white d-flex align-items-center justify-content-center fw-bold">
                    {{ strtoupper(substr(Auth::guard('admin')->user()->name, 0, 1)) }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.logout') }}" class="d-inline">
                @csrf
                <button type="submit" class="btn logout-btn text-white">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <div class="row g-4 mt-3">

        <!-- Stats Cards -->
        <div class="col-md-3">
            <div class="stat-card text-center">
                <div class="stat-icon bg-primary mb-3 mx-auto">
                    <i class="bi bi-people"></i>
                </div>
                <h4 class="fw-bold text-dark">1,234</h4>
                <p class="text-muted">Total Users</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card text-center">
                <div class="stat-icon bg-success mb-3 mx-auto">
                    <i class="bi bi-check-circle"></i>
                </div>
                <h4 class="fw-bold text-dark">892</h4>
                <p class="text-muted">Active Today</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card text-center">
                <div class="stat-icon bg-warning mb-3 mx-auto">
                    <i class="bi bi-clock-history"></i>
                </div>
                <h4 class="fw-bold text-dark">45</h4>
                <p class="text-muted">Pending Tasks</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card text-center">
                <div class="stat-icon bg-danger mb-3 mx-auto">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <h4 class="fw-bold text-dark">3</h4>
                <p class="text-muted">Issues</p>
            </div>
        </div>

        <!-- Chart -->
        <div class="col-lg-8">
            <div class="chart-container">
                <canvas id="userChart"></canvas>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="col-lg-4">
            <div class="glass-card h-100">
                <h5 class="fw-bold text-dark mb-3">
                    <i class="bi bi-activity me-2"></i> Recent Activity
                </h5>
                <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:40px;height:40px;">
                        <i class="bi bi-person-plus"></i>
                    </div>
                    <div>
                        <p class="mb-0 fw-semibold">New user registered</p>
                        <small class="text-muted">2 minutes ago</small>
                    </div>
                </div>
                <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                    <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:40px;height:40px;">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div>
                        <p class="mb-0 fw-semibold">Backup completed</p>
                        <small class="text-muted">1 hour ago</small>
                    </div>
                </div>
                <div class="d-flex align-items-center">
                    <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:40px;height:40px;">
                        <i class="bi bi-bell"></i>
                    </div>
                    <div>
                        <p class="mb-0 fw-semibold">System update available</p>
                        <small class="text-muted">3 hours ago</small>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // User Growth Chart
    const ctx = document.getElementById('userChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                label: 'New Users',
                data: [65, 89, 120, 105, 160, 195],
                borderColor: 'rgba(67, 97, 238, 1)',
                backgroundColor: 'rgba(67, 97, 238, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' },
                title: { display: true, text: 'User Growth (Last 6 Months)' }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>
</body>
</html>