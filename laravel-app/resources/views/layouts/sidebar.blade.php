<!-- Sidebar Navigation -->
<ul class="nav flex-column">
    @if(auth()->user()->isAdmin())
        <!-- Admin Menu -->
        <li class="nav-item">
            <a href="{{ route('admin-dashboard') }}" class="nav-link {{ request()->routeIs('admin-dashboard') ? 'active' : '' }}">
                <i class="fas fa-chart-line"></i> Dashboard
            </a>
        </li>
        
        <li class="nav-item">
            <a href="{{ route('admin-security-audit-log') }}" class="nav-link {{ request()->routeIs('admin-security-*') ? 'active' : '' }}">
                <i class="fas fa-lock"></i> Security & Audit
            </a>
            <ul class="nav flex-column ms-3" style="display: {{ request()->routeIs('admin-security-*') ? 'block' : 'none' }}">
                <li><a href="{{ route('admin-security-audit-log') }}" class="nav-link small">Audit Log</a></li>
                <li><a href="{{ route('admin-security-monitoring') }}" class="nav-link small">Monitoring</a></li>
                <li><a href="{{ route('admin-security-pentest') }}" class="nav-link small">Pentest Simulation</a></li>
            </ul>
        </li>
        
        <li class="nav-item">
            <a href="{{ route('admin-fake-money-history') }}" class="nav-link {{ request()->routeIs('admin-fake-money-*') ? 'active' : '' }}">
                <i class="fas fa-money-bill-wave"></i> Fake Money Detection
            </a>
        </li>
    @else
        <!-- Kasir Menu -->
        <li class="nav-item">
            <a href="{{ route('kasir-dashboard') }}" class="nav-link {{ request()->routeIs('kasir-dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
        </li>
        
        <li class="nav-item">
            <a href="{{ route('kasir-pos-index') }}" class="nav-link {{ request()->routeIs('kasir-pos-*') ? 'active' : '' }}">
                <i class="fas fa-cash-register"></i> POS Transaksi
            </a>
        </li>
        
        <li class="nav-item">
            <a href="{{ route('kasir-membership-create') }}" class="nav-link {{ request()->routeIs('kasir-membership-*') ? 'active' : '' }}">
                <i class="fas fa-users"></i> Membership
            </a>
        </li>
        
        <li class="nav-item">
            <a href="{{ route('kasir-fake-money-scanner') }}" class="nav-link">
                <i class="fas fa-camera"></i> Scan Uang
            </a>
        </li>
    @endif
    
    <!-- Divider -->
    <hr class="my-3">
    
    <!-- Logout -->
    <li class="nav-item">
        <form method="POST" action="{{ route('logout') }}" class="d-inline">
            @csrf
            <button type="submit" class="nav-link btn btn-link text-start w-100" style="text-decoration: none;">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </form>
    </li>
</ul>
