<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'POS Gym System')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    @yield('extra-css')
</head>
<body class="bg-dark text-light">
    @auth
        <div class="wrapper">
            <!-- Sidebar -->
            <nav class="sidebar bg-dark border-end border-secondary">
                <div class="sidebar-header p-3">
                    <h5 class="mb-0">
                        <i class="fas fa-dumbbell"></i> POS Gym System
                    </h5>
                </div>
                
                @include('layouts.sidebar')
            </nav>
            
            <!-- Main Content -->
            <div class="main-content">
                <!-- Navbar -->
                @include('layouts.navbar')
                
                <!-- Page Content -->
                <main class="container-fluid p-4">
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Error!</strong>
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    @yield('content')
                </main>
            </div>
        </div>
    @else
        @yield('content')
    @endauth
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script src="{{ asset('js/app.js') }}"></script>
    
    <!-- Theme and Sidebar Toggle Script -->
    <script>
        // Theme management and sidebar collapse
        class LayoutManager {
            constructor() {
                this.theme = localStorage.getItem('theme') || 'dark';
                this.sidebarCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
                this.init();
            }

            init() {
                this.applyTheme(this.theme);
                this.applySidebarState();
                this.setupThemeToggle();
                this.setupSidebarToggle();
                this.updateThemeIcon();
            }

            applyTheme(theme) {
                const body = document.body;
                body.classList.remove('bg-dark', 'text-light', 'bg-light', 'text-dark');

                if (theme === 'dark') {
                    body.classList.add('bg-dark', 'text-light');
                    this.updateElementsForDarkMode();
                } else {
                    body.classList.add('bg-light', 'text-dark');
                    this.updateElementsForLightMode();
                }

                this.theme = theme;
                localStorage.setItem('theme', theme);
                this.updateThemeIcon();
            }

            applySidebarState() {
                const wrapper = document.querySelector('.wrapper');
                if (!wrapper) return;
                wrapper.classList.toggle('sidebar-collapsed', this.sidebarCollapsed);
            }

            setupThemeToggle() {
                const toggle = document.getElementById('theme-toggle');
                if (!toggle) return;
                toggle.addEventListener('click', () => {
                    this.theme = this.theme === 'dark' ? 'light' : 'dark';
                    this.applyTheme(this.theme);
                });
            }

            setupSidebarToggle() {
                const toggle = document.getElementById('sidebar-toggle');
                if (!toggle) return;
                toggle.addEventListener('click', () => {
                    this.sidebarCollapsed = !this.sidebarCollapsed;
                    localStorage.setItem('sidebarCollapsed', this.sidebarCollapsed);
                    this.applySidebarState();
                });
            }

            updateThemeIcon() {
                const icon = document.getElementById('theme-icon');
                if (icon) {
                    icon.className = this.theme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
                }
            }

            updateElementsForDarkMode() {
                document.querySelectorAll('.navbar').forEach(nav => {
                    nav.classList.remove('navbar-light', 'bg-light');
                    nav.classList.add('navbar-dark', 'bg-dark');
                });

                document.querySelectorAll('.card').forEach(card => {
                    card.classList.remove('bg-light', 'text-dark', 'border-light');
                    card.classList.add('bg-dark', 'text-light', 'border-secondary');
                });

                document.querySelectorAll('.dropdown-menu').forEach(menu => {
                    menu.classList.remove('bg-light');
                    menu.classList.add('bg-dark');
                });

                document.querySelectorAll('.form-control, .form-select').forEach(control => {
                    control.classList.remove('bg-light', 'text-dark', 'border-light');
                    control.classList.add('bg-dark', 'text-light', 'border-secondary');
                });

                document.querySelectorAll('.btn-outline-secondary').forEach(btn => {
                    btn.classList.remove('btn-outline-secondary');
                    btn.classList.add('btn-outline-light');
                });

                document.querySelectorAll('.table').forEach(table => {
                    table.classList.remove('table-light');
                    table.classList.add('table-dark');
                });

                document.querySelectorAll('.alert').forEach(alert => {
                    if (!alert.classList.contains('alert-danger') && !alert.classList.contains('alert-success')) {
                        alert.classList.remove('alert-light');
                        alert.classList.add('alert-dark');
                    }
                });
            }

            updateElementsForLightMode() {
                document.querySelectorAll('.navbar').forEach(nav => {
                    nav.classList.remove('navbar-dark', 'bg-dark');
                    nav.classList.add('navbar-light', 'bg-light');
                });

                document.querySelectorAll('.card').forEach(card => {
                    card.classList.remove('bg-dark', 'text-light', 'border-secondary');
                    card.classList.add('bg-light', 'text-dark', 'border-light');
                });

                document.querySelectorAll('.dropdown-menu').forEach(menu => {
                    menu.classList.remove('bg-dark');
                    menu.classList.add('bg-light');
                });

                document.querySelectorAll('.form-control, .form-select').forEach(control => {
                    control.classList.remove('bg-dark', 'text-light', 'border-secondary');
                    control.classList.add('bg-light', 'text-dark', 'border-light');
                });

                document.querySelectorAll('.btn-outline-light').forEach(btn => {
                    btn.classList.remove('btn-outline-light');
                    btn.classList.add('btn-outline-secondary');
                });

                document.querySelectorAll('.table').forEach(table => {
                    table.classList.remove('table-dark');
                    table.classList.add('table-light');
                });

                document.querySelectorAll('.alert').forEach(alert => {
                    if (!alert.classList.contains('alert-danger') && !alert.classList.contains('alert-success')) {
                        alert.classList.remove('alert-dark');
                        alert.classList.add('alert-light');
                    }
                });
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            new LayoutManager();
        });
    </script>
    
    @yield('extra-js')
</body>
</html>
