<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'POS Gym Management')</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
    
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.3/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.3/dist/sweetalert2.all.min.js"></script>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #0d6efd;
            --secondary: #6c757d;
            --success: #198754;
            --danger: #dc3545;
            --warning: #ffc107;
            --info: #0dcaf0;
            --dark: #212529;
            --light: #f8f9fa;
            --darker: #1a1a1a;
            --card-bg: #f8f9fa;
            --sidebar-width: 260px;
            --topbar-height: 70px;
        }

        * {
            font-family: 'Poppins', sans-serif;
        }

        /* Dark Mode */
        [data-bs-theme="dark"] {
            --card-bg: #2a2a2a;
            --darker: #1a1a1a;
        }

        body {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            overflow-x: hidden;
        }

        body.dark-mode {
            background: linear-gradient(135deg, #1a1a1a 0%, #0d0d0d 100%);
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: #fff;
            border-right: 1px solid #e9ecef;
            padding-top: var(--topbar-height);
            overflow-y: auto;
            z-index: 1000;
            transition: all 0.3s ease;
        }

        body.dark-mode .sidebar {
            background: var(--darker);
            border-right-color: #333;
        }

        .sidebar-brand {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid #e9ecef;
            margin-bottom: 10px;
        }

        body.dark-mode .sidebar-brand {
            border-bottom-color: #333;
        }

        .sidebar-brand h4 {
            margin: 0;
            color: var(--primary);
            font-weight: 700;
        }

        .sidebar-brand small {
            color: var(--secondary);
            display: block;
            margin-top: 5px;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-menu li {
            margin: 5px 0;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: var(--secondary);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }

        body.dark-mode .sidebar-menu a {
            color: #bbb;
        }

        .sidebar-menu a:hover {
            background: #f0f0f0;
            color: var(--primary);
            border-left-color: var(--primary);
        }

        body.dark-mode .sidebar-menu a:hover {
            background: #333;
            color: var(--primary);
            border-left-color: var(--primary);
        }

        .sidebar-menu a.active {
            background: #e7f1ff;
            color: var(--primary);
            border-left-color: var(--primary);
            font-weight: 600;
        }

        body.dark-mode .sidebar-menu a.active {
            background: #1a3a5c;
            color: var(--primary);
        }

        .sidebar-menu a i {
            width: 30px;
            text-align: center;
            margin-right: 10px;
        }

        .sidebar-menu .menu-label {
            padding: 15px 20px 10px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            color: var(--secondary);
            letter-spacing: 0.5px;
        }

        /* Topbar */
        .topbar {
            position: fixed;
            top: 0;
            left: var(--sidebar-width);
            right: 0;
            height: var(--topbar-height);
            background: #fff;
            border-bottom: 1px solid #e9ecef;
            z-index: 999;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            transition: all 0.3s ease;
        }

        body.dark-mode .topbar {
            background: var(--darker);
            border-bottom-color: #333;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .topbar-search {
            position: relative;
            width: 300px;
        }

        .topbar-search input {
            width: 100%;
            padding: 10px 15px 10px 40px;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            background: var(--card-bg);
            font-size: 14px;
        }

        body.dark-mode .topbar-search input {
            border-color: #333;
            background: #333;
            color: #fff;
        }

        .topbar-search i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--secondary);
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .topbar-icons {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .topbar-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--card-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            color: var(--secondary);
        }

        .topbar-icon:hover {
            background: var(--primary);
            color: #fff;
        }

        .topbar-icon .badge {
            position: absolute;
            top: -5px;
            right: -5px;
            font-size: 10px;
            padding: 2px 6px;
        }

        .user-info p {
            margin: 0;
            font-size: 14px;
            font-weight: 600;
        }

        .user-info small {
            display: block;
            color: var(--secondary);
            font-size: 12px;
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            margin-top: var(--topbar-height);
            padding: 30px;
            min-height: calc(100vh - var(--topbar-height));
        }

        body.dark-mode .main-content {
            background: linear-gradient(135deg, #1a1a1a 0%, #0d0d0d 100%);
            color: #fff;
        }

        /* Dashboard Container */
        .dashboard-container {
            max-width: 100%;
        }

        .dashboard-title {
            font-size: 32px;
            font-weight: 700;
            color: var(--dark);
            display: flex;
            align-items: center;
        }

        body.dark-mode .dashboard-title {
            color: #fff;
        }

        .dashboard-date {
            color: var(--secondary);
            font-size: 14px;
        }

        /* Stat Cards */
        .stat-card {
            background: #fff;
            border: none;
            border-radius: 12px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            overflow: hidden;
        }

        body.dark-mode .stat-card {
            background: var(--darker);
            border: 1px solid #333;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.12);
        }

        .stat-card-primary .stat-icon {
            background: linear-gradient(135deg, rgba(13, 110, 253, 0.2) 0%, rgba(13, 110, 253, 0.1) 100%);
            color: var(--primary);
        }

        .stat-card-success .stat-icon {
            background: linear-gradient(135deg, rgba(25, 135, 84, 0.2) 0%, rgba(25, 135, 84, 0.1) 100%);
            color: var(--success);
        }

        .stat-card-info .stat-icon {
            background: linear-gradient(135deg, rgba(13, 202, 240, 0.2) 0%, rgba(13, 202, 240, 0.1) 100%);
            color: var(--info);
        }

        .stat-card-warning .stat-icon {
            background: linear-gradient(135deg, rgba(255, 193, 7, 0.2) 0%, rgba(255, 193, 7, 0.1) 100%);
            color: var(--warning);
        }

        .stat-card-danger .stat-icon {
            background: linear-gradient(135deg, rgba(220, 53, 69, 0.2) 0%, rgba(220, 53, 69, 0.1) 100%);
            color: var(--danger);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            flex-shrink: 0;
        }

        .stat-label {
            font-size: 13px;
            color: var(--secondary);
            margin-bottom: 5px;
            font-weight: 500;
        }

        body.dark-mode .stat-label {
            color: #bbb;
        }

        .stat-value {
            font-size: 24px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 5px;
        }

        body.dark-mode .stat-value {
            color: #fff;
        }

        .stat-change {
            font-size: 12px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .stat-change.positive {
            color: var(--success);
        }

        .stat-change.neutral {
            color: var(--secondary);
        }

        .stat-change i {
            font-size: 10px;
        }

        /* Chart Cards */
        .chart-card {
            background: #fff;
            border: none;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        body.dark-mode .chart-card {
            background: var(--darker);
            border: 1px solid #333;
        }

        .chart-card:hover {
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.12);
        }

        .chart-header {
            padding: 20px;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        body.dark-mode .chart-header {
            border-bottom-color: #333;
        }

        .chart-header h5 {
            margin: 0;
            font-weight: 600;
            color: var(--dark);
        }

        body.dark-mode .chart-header h5 {
            color: #fff;
        }

        .chart-filter input,
        .chart-filter select {
            font-size: 13px;
            padding: 6px 10px;
            border: 1px solid #e9ecef;
            border-radius: 8px;
        }

        body.dark-mode .chart-filter input,
        body.dark-mode .chart-filter select {
            background: #333;
            color: #fff;
            border-color: #555;
        }

        body.dark-mode .chart-filter select {
            background: #333;
            color: #fff;
            border-color: #555;
        }

        .chart-body {
            padding: 20px;
        }

        /* Activity Timeline */
        .activity-timeline {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .activity-item {
            display: flex;
            gap: 15px;
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: #fff;
            font-size: 16px;
        }

        .activity-icon.info {
            background: rgba(13, 110, 253, 0.2);
            color: var(--primary);
        }

        .activity-icon.success {
            background: rgba(25, 135, 84, 0.2);
            color: var(--success);
        }

        .activity-icon.warning {
            background: rgba(255, 193, 7, 0.2);
            color: var(--warning);
        }

        .activity-icon.danger {
            background: rgba(220, 53, 69, 0.2);
            color: var(--danger);
        }

        .activity-action {
            font-size: 14px;
            font-weight: 600;
            color: var(--dark);
        }

        body.dark-mode .activity-action {
            color: #fff;
        }

        /* Product List */
        .product-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .product-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px;
            background: var(--card-bg);
            border-radius: 8px;
        }

        body.dark-mode .product-item {
            background: #333;
        }

        .product-name {
            margin: 0;
            font-size: 14px;
            font-weight: 600;
            color: var(--dark);
        }

        body.dark-mode .product-name {
            color: #fff;
        }

        /* Security Stats */
        .security-stats {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .security-item {
            display: flex;
            gap: 15px;
            align-items: center;
            padding: 15px;
            background: var(--card-bg);
            border-radius: 8px;
        }

        body.dark-mode .security-item {
            background: #333;
        }

        .security-icon {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 18px;
            color: #fff;
        }

        .security-icon.success {
            background: rgba(25, 135, 84, 0.2);
            color: var(--success);
        }

        .security-icon.warning {
            background: rgba(255, 193, 7, 0.2);
            color: var(--warning);
        }

        .security-icon.info {
            background: rgba(13, 202, 240, 0.2);
            color: var(--info);
        }

        .security-info p {
            margin: 0;
            font-size: 14px;
            font-weight: 600;
            color: var(--dark);
        }

        body.dark-mode .security-info p {
            color: #fff;
        }

        /* Quick Actions */
        .quick-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .quick-action-btn {
            display: flex;
            gap: 12px;
            align-items: center;
            padding: 15px;
            background: var(--card-bg);
            border: 2px solid transparent;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.3s ease;
            color: var(--dark);
        }

        body.dark-mode .quick-action-btn {
            background: #333;
            color: #fff;
        }

        .quick-action-btn:hover {
            border-color: var(--primary);
            background: #f0f7ff;
        }

        body.dark-mode .quick-action-btn:hover {
            background: #1a3a5c;
            border-color: var(--primary);
        }

        .quick-action-icon {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            background: linear-gradient(135deg, var(--primary) 0%, #0a58ca 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 18px;
            flex-shrink: 0;
        }

        .quick-action-text p {
            margin: 0;
            font-size: 14px;
            font-weight: 600;
        }

        .quick-action-text small {
            display: block;
            color: var(--secondary);
            font-size: 12px;
            margin-top: 2px;
        }

        /* Loading Animation */
        .spinner-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            backdrop-filter: blur(2px);
        }

        .spinner-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 20px;
        }

        .spinner {
            width: 50px;
            height: 50px;
            border: 4px solid rgba(255, 255, 255, 0.3);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .spinner-text {
            color: #fff;
            font-size: 16px;
            font-weight: 500;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                width: 250px;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .topbar {
                left: 0;
            }

            .main-content {
                margin-left: 0;
                padding: 20px;
            }

            .topbar-search {
                display: none;
            }

            .stat-card {
                flex-direction: column;
                text-align: center;
            }
        }

        /* Utils */
        .text-muted {
            color: var(--secondary) !important;
        }

        body.dark-mode .text-muted {
            color: #bbb !important;
        }
    </style>

    @stack('styles')
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <h4><i class="fas fa-dumbbell me-2"></i>POS Gym</h4>
            <small>Management System</small>
        </div>

        <ul class="sidebar-menu">
            <li class="menu-label">Main</li>
            <li><a href="/dashboard" class="@if(request()->is('dashboard')) active @endif">
                <i class="fas fa-chart-line"></i>
                <span>Dashboard</span>
            </a></li>

            <li class="menu-label">Operations</li>
            <li><a href="/kasir/pos" class="@if(request()->is('kasir/pos*')) active @endif">
                <i class="fas fa-shopping-cart"></i>
                <span>Transaksi POS</span>
            </a></li>
            <li><a href="/kasir/membership" class="@if(request()->is('kasir/membership*')) active @endif">
                <i class="fas fa-users"></i>
                <span>Membership</span>
            </a></li>
            <li><a href="/kasir/fake-money" class="@if(request()->is('kasir/fake-money*')) active @endif">
                <i class="fas fa-money-check"></i>
                <span>Deteksi Uang Palsu</span>
            </a></li>

            @if(auth()->user()->isAdmin())
            <li class="menu-label">Administration</li>
            <li><a href="/admin/users" class="@if(request()->is('admin/users*')) active @endif">
                <i class="fas fa-user-tie"></i>
                <span>Manajemen Pengguna</span>
            </a></li>
            <li><a href="/admin/products" class="@if(request()->is('admin/products*')) active @endif">
                <i class="fas fa-box"></i>
                <span>Produk</span>
            </a></li>
            <li><a href="/admin/reports" class="@if(request()->is('admin/reports*')) active @endif">
                <i class="fas fa-file-alt"></i>
                <span>Laporan</span>
            </a></li>

            <li class="menu-label">Security</li>
            <li><a href="/admin/security/audit-log" class="@if(request()->is('admin/security*')) active @endif">
                <i class="fas fa-lock"></i>
                <span>Audit Log</span>
            </a></li>
            <li><a href="/admin/security/monitoring" class="@if(request()->is('admin/security/monitoring*')) active @endif">
                <i class="fas fa-shield-alt"></i>
                <span>Security Monitoring</span>
            </a></li>
            @endif

            <li class="menu-label">Account</li>
            <li><a href="/profile">
                <i class="fas fa-user-circle"></i>
                <span>Profil</span>
            </a></li>
            <li><a href="/logout">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a></li>
        </ul>
    </div>

    <!-- Topbar -->
    <div class="topbar" id="topbar">
        <div class="topbar-left">
            <button class="btn btn-sm btn-outline-secondary d-lg-none" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
            <div class="topbar-search d-none d-md-block">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Cari...">
            </div>
        </div>

        <div class="topbar-right">
            <div class="topbar-icons">
                <div class="topbar-icon" onclick="toggleNotifications()">
                    <i class="fas fa-bell"></i>
                    <span class="badge bg-danger">3</span>
                </div>
                <div class="topbar-icon" onclick="toggleDarkMode()">
                    <i class="fas fa-moon" id="darkModeIcon"></i>
                </div>
            </div>

            <div class="topbar-user">
                <div class="user-avatar">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
                <div class="user-info">
                    <p>{{ auth()->user()->name }}</p>
                    <small>{{ ucfirst(auth()->user()->role) }}</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        @yield('content')
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Dark Mode Toggle
        function toggleDarkMode() {
            const html = document.documentElement;
            const isDark = html.getAttribute('data-bs-theme') === 'dark';
            
            if (isDark) {
                html.removeAttribute('data-bs-theme');
                document.body.classList.remove('dark-mode');
                localStorage.setItem('theme', 'light');
                document.getElementById('darkModeIcon').classList.remove('fa-sun');
                document.getElementById('darkModeIcon').classList.add('fa-moon');
            } else {
                html.setAttribute('data-bs-theme', 'dark');
                document.body.classList.add('dark-mode');
                localStorage.setItem('theme', 'dark');
                document.getElementById('darkModeIcon').classList.remove('fa-moon');
                document.getElementById('darkModeIcon').classList.add('fa-sun');
            }
        }

        // Load saved theme
        document.addEventListener('DOMContentLoaded', function() {
            const theme = localStorage.getItem('theme') || 'light';
            if (theme === 'dark') {
                document.documentElement.setAttribute('data-bs-theme', 'dark');
                document.body.classList.add('dark-mode');
                document.getElementById('darkModeIcon').classList.remove('fa-moon');
                document.getElementById('darkModeIcon').classList.add('fa-sun');
            }
        });

        // Sidebar Toggle (Mobile)
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
        }

        // Notifications Toggle
        function toggleNotifications() {
            Swal.fire({
                title: 'Notifikasi',
                html: `
                    <div style="text-align: left;">
                        <div style="padding: 10px; border-bottom: 1px solid #ddd;">
                            <strong>Transaksi Baru</strong>
                            <small style="display: block; color: #999;">5 menit yang lalu</small>
                        </div>
                        <div style="padding: 10px; border-bottom: 1px solid #ddd;">
                            <strong>Member Baru Terdaftar</strong>
                            <small style="display: block; color: #999;">10 menit yang lalu</small>
                        </div>
                        <div style="padding: 10px;">
                            <strong>Alert Keamanan</strong>
                            <small style="display: block; color: #999;">30 menit yang lalu</small>
                        </div>
                    </div>
                `,
                icon: 'info',
                confirmButtonText: 'Tutup'
            });
        }

        // Show Loading
        function showLoading(message = 'Memproses...') {
            const overlay = document.createElement('div');
            overlay.className = 'spinner-overlay';
            overlay.id = 'loadingOverlay';
            overlay.innerHTML = `
                <div class="spinner-content">
                    <div class="spinner"></div>
                    <div class="spinner-text">${message}</div>
                </div>
            `;
            document.body.appendChild(overlay);
        }

        // Hide Loading
        function hideLoading() {
            const overlay = document.getElementById('loadingOverlay');
            if (overlay) overlay.remove();
        }

        // SweetAlert Helpers
        function showSuccess(title, message) {
            Swal.fire({
                title: title,
                text: message,
                icon: 'success',
                confirmButtonText: 'OK'
            });
        }

        function showError(title, message) {
            Swal.fire({
                title: title,
                text: message,
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }

        function showInfo(title, message) {
            Swal.fire({
                title: title,
                text: message,
                icon: 'info',
                confirmButtonText: 'OK'
            });
        }

        function showConfirm(title, message, onConfirm) {
            Swal.fire({
                title: title,
                text: message,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    onConfirm();
                }
            });
        }
    </script>

    @stack('scripts')
</body>
</html>
