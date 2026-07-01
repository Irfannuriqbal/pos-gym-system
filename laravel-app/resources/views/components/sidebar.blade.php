<!-- Sidebar Navigation -->
<nav id="sidebar" class="col-md-3 col-lg-2 d-md-block bg-dark sidebar collapse">
    <div class="position-sticky pt-3">
        <!-- Logo/Brand -->
        <div class="px-3 mb-4">
            <h5 class="text-white mb-0">
                <i class="fas fa-dumbbell text-primary me-2"></i>
                Gym POS
            </h5>
            <small class="text-muted">Management System</small>
        </div>

        <!-- Navigation Menu -->
        <ul class="nav flex-column">
            <!-- Dashboard -->
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin-dashboard') ? 'active' : '' }}"
                   href="{{ route('admin-dashboard') }}">
                    <i class="fas fa-tachometer-alt me-2"></i>
                    Dashboard
                </a>
            </li>

            <!-- Security Section -->
            <li class="nav-item">
                <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
                    <span>Security</span>
                </h6>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin-security-audit-log') ? 'active' : '' }}"
                   href="{{ route('admin-security-audit-log') }}">
                    <i class="fas fa-shield-alt me-2"></i>
                    Audit Log
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin-security-monitoring') ? 'active' : '' }}"
                   href="{{ route('admin-security-monitoring') }}">
                    <i class="fas fa-chart-line me-2"></i>
                    Monitoring
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin-security-pentest') ? 'active' : '' }}"
                   href="{{ route('admin-security-pentest') }}">
                    <i class="fas fa-bug me-2"></i>
                    Penetration Test
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin-security-pentest-results') ? 'active' : '' }}"
                   href="{{ route('admin-security-pentest-results') }}">
                    <i class="fas fa-chart-bar me-2"></i>
                    Test Results
                </a>
            </li>

            <!-- Management Section -->
            <li class="nav-item">
                <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
                    <span>Management</span>
                </h6>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="fas fa-users me-2"></i>
                    Members
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="fas fa-box me-2"></i>
                    Products
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="fas fa-receipt me-2"></i>
                    Transactions
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="fas fa-file-contract me-2"></i>
                    Contracts
                </a>
            </li>

            <!-- Reports Section -->
            <li class="nav-item">
                <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
                    <span>Reports</span>
                </h6>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="fas fa-chart-pie me-2"></i>
                    Sales Report
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="fas fa-money-bill-wave me-2"></i>
                    Revenue Report
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="fas fa-user-plus me-2"></i>
                    Membership Report
                </a>
            </li>
        </ul>

        <!-- User Info & Logout -->
        <div class="border-top mt-4 pt-3 px-3">
            <div class="d-flex align-items-center mb-3">
                <div class="flex-shrink-0">
                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center"
                         style="width: 32px; height: 32px;">
                        <i class="fas fa-user text-white"></i>
                    </div>
                </div>
                <div class="flex-grow-1 ms-2">
                    <small class="text-white d-block">{{ auth()->user()->name }}</small>
                    <small class="text-muted">{{ ucfirst(auth()->user()->role) }}</small>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm w-100">
                    <i class="fas fa-sign-out-alt me-1"></i>
                    Logout
                </button>
            </form>
        </div>
    </div>
</nav>

<style>
.sidebar {
    min-height: 100vh;
}

.sidebar .nav-link {
    color: rgba(255, 255, 255, 0.75);
    padding: 0.5rem 1rem;
    margin-bottom: 0.25rem;
    border-radius: 0.25rem;
}

.sidebar .nav-link:hover {
    color: #fff;
    background-color: rgba(255, 255, 255, 0.1);
}

.sidebar .nav-link.active {
    color: #fff;
    background-color: #0d6efd;
}

.sidebar .nav-link i {
    width: 16px;
    text-align: center;
}

.sidebar-heading {
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-weight: 600;
}

.sidebar .border-top {
    border-color: rgba(255, 255, 255, 0.1) !important;
}

@media (max-width: 767.98px) {
    .sidebar {
        position: fixed;
        top: 0;
        left: -100%;
        width: 250px;
        z-index: 1000;
        transition: left 0.3s ease;
    }

    .sidebar.show {
        left: 0;
    }
}
</style>