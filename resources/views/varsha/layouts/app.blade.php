<!doctype html>
<html lang="en" class="layout-menu-fixed layout-compact" data-assets-path="{{ asset('sneat/assets/') }}/" data-template="vertical-menu-template-free">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>@yield('title', 'Varsha Fashion')</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('sneat/assets/img/favicon/favicon.ico') }}" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet" />

    <link rel="stylesheet" href="{{ asset('sneat/assets/vendor/fonts/iconify-icons.css') }}" />
    <link rel="stylesheet" href="{{ asset('sneat/assets/vendor/css/core.css') }}" />
    <link rel="stylesheet" href="{{ asset('sneat/assets/css/demo.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/dark-mode.css') }}" />
    <link rel="stylesheet" href="{{ asset('sneat/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />

    <script src="{{ asset('sneat/assets/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('sneat/assets/js/config.js') }}"></script>
</head>
<body>
@php
    $sessionRole = (int) session('varsha_role');
    $modules = config('varsha.modules', []);
@endphp
<div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
        <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
            <div class="app-brand demo">
                <a href="{{ route('varsha.dashboard') }}" class="app-brand-link">
                    <span class="app-brand-text demo menu-text fw-bold">Varsha Fashion</span>
                </a>
                <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block">
                    <i class="bx bx-chevron-left bx-sm align-middle"></i>
                </a>
            </div>
            <div class="menu-inner-shadow"></div>
            <ul class="menu-inner py-1">
                @if (in_array($sessionRole, [1, 6]))
                    <li class="menu-item {{ request()->routeIs('varsha.dashboard') ? 'active' : '' }}">
                        <a href="{{ route('varsha.dashboard') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-home-smile"></i>
                            <div>Dashboard</div>
                        </a>
                    </li>
                @endif

                @if (in_array($sessionRole, [1, 6]))
                    <li class="menu-item {{ request()->routeIs('varsha.users.create') ? 'active' : '' }}">
                        <a href="{{ route('varsha.users.create') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-user-plus"></i>
                            <div>Add User</div>
                        </a>
                    </li>
                @endif

                @foreach ($modules as $key => $module)
                    @if (in_array($sessionRole, [1, 6]) || $sessionRole === (int) $module['role'])
                        <li class="menu-item {{ request()->routeIs('varsha.modules.*') && request()->route('module') === $key ? 'active' : '' }}">
                            <a href="{{ route('varsha.modules.users', ['module' => $key]) }}" class="menu-link">
                                <i class="menu-icon tf-icons bx {{ $module['icon'] ?? 'bx-table' }}"></i>
                                <div>{{ $module['label'] }}</div>
                            </a>
                        </li>
                    @endif
                @endforeach
            </ul>
        </aside>

        <div class="layout-page">
            <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme" id="layout-navbar">
                <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-block">
                    <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                        <i class="bx bx-menu bx-sm"></i>
                    </a>
                </div>
                <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
                    <!-- Search -->
                    <div class="navbar-nav align-items-center position-relative w-100 me-4">
                        <form action="{{ route('varsha.search') }}" method="GET" class="nav-item d-flex align-items-center w-100 mb-0">
                            <i class="bx bx-search fs-4 lh-0"></i>
                            <input type="text" name="q" id="globalSearchInput" class="form-control border-0 shadow-none ps-1 ps-sm-2 w-100" placeholder="Search entire app... (Press /)" aria-label="Search..." autocomplete="off" value="{{ request('q') }}" />
                        </form>
                        
                        <!-- Search Results Dropdown -->
                        <div id="searchResultsDropdown" class="dropdown-menu dropdown-menu-start w-100 mt-2 p-2 shadow-sm" style="display: none; position: absolute; top: 100%; left: 0; max-height: 400px; overflow-y: auto; z-index: 1000;">
                            <!-- Results will be injected here via JS -->
                        </div>
                    </div>
                    <!-- /Search -->

                    <ul class="navbar-nav flex-row align-items-center ms-auto">
                        <!-- Theme Toggle -->
                        <li class="nav-item me-3">
                            <a class="nav-link style-switcher-toggle hide-arrow" href="javascript:void(0);" onclick="toggleTheme()">
                                <i class="bx bx-sm bx-moon" id="theme-icon"></i>
                            </a>
                        </li>
                        <!-- /Theme Toggle -->

                        <li class="nav-item me-3">
                            <span class="badge bg-label-primary">{{ session('varsha_name') }}</span>
                        </li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('varsha.logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger">Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </nav>

            <div class="content-wrapper">
                <div class="container-xxl flex-grow-1 container-p-y">
                    @if (session('status'))
                        <div class="alert alert-success">{{ session('status') }}</div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @yield('content')
                </div>

                <!-- Footer -->
                <footer class="content-footer footer bg-footer-theme">
                    <div class="container-xxl">
                        <div class="footer-container d-flex align-items-center justify-content-center py-4">
                            <div class="text-secondary text-center">
                                © 2026, Designed & Developed by <strong>Jigar Joshi</strong>
                            </div>
                        </div>
                    </div>
                </footer>
                <!-- / Footer -->

                <div class="content-backdrop fade"></div>
            </div>
        </div>
    </div>
    <div class="layout-overlay layout-menu-toggle"></div>
</div>

<script src="{{ asset('sneat/assets/vendor/libs/jquery/jquery.js') }}"></script>
<script src="{{ asset('sneat/assets/vendor/libs/popper/popper.js') }}"></script>
<script src="{{ asset('sneat/assets/vendor/js/bootstrap.js') }}"></script>
<script src="{{ asset('sneat/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
<script src="{{ asset('sneat/assets/vendor/js/menu.js') }}"></script>
<script src="{{ asset('sneat/assets/js/main.js') }}"></script>
<script>
    // Theme toggle script
    function toggleTheme() {
        const currentTheme = document.documentElement.getAttribute('data-bs-theme');
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        
        // Update DOM
        document.documentElement.setAttribute('data-bs-theme', newTheme);
        const icon = document.getElementById('theme-icon');
        
        if(newTheme === 'dark') {
            icon.classList.remove('bx-moon');
            icon.classList.add('bx-sun');
            localStorage.setItem('theme', 'dark');
        } else {
            icon.classList.remove('bx-sun');
            icon.classList.add('bx-moon');
            localStorage.setItem('theme', 'light');
        }
    }

    // Initialize theme
    if(localStorage.getItem('theme') === 'dark') {
        document.documentElement.setAttribute('data-bs-theme', 'dark');
        document.addEventListener('DOMContentLoaded', () => {
            const icon = document.getElementById('theme-icon');
            if(icon) {
                icon.classList.remove('bx-moon');
                icon.classList.add('bx-sun');
            }
        });
    }

    // Global Search Logic
    const searchInput = document.getElementById('globalSearchInput');
    const searchResults = document.getElementById('searchResultsDropdown');
    let searchTimeout;

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            const query = this.value.trim();

            if (query.length < 2) {
                searchResults.style.display = 'none';
                return;
            }

            searchTimeout = setTimeout(() => {
                fetch(`{{ route('varsha.search') }}?q=${encodeURIComponent(query)}`)
                    .then(response => response.json())
                    .then(data => {
                        searchResults.innerHTML = '';
                        
                        if (data.length === 0) {
                            searchResults.innerHTML = '<div class="p-2 text-muted text-center"><small>No results found</small></div>';
                        } else {
                            data.forEach(item => {
                                const el = document.createElement('a');
                                el.href = item.url;
                                el.className = 'dropdown-item d-flex flex-column mb-1 rounded';
                                el.innerHTML = `
                                    <span class="fw-semibold text-primary"><i class="bx bx-link me-1"></i>${item.title}</span>
                                    <small class="text-muted">${item.subtitle} <span class="badge bg-label-secondary ms-1 p-1" style="font-size: 0.65em;">${item.group}</span></small>
                                `;
                                searchResults.appendChild(el);
                            });
                        }
                        searchResults.style.display = 'block';
                    });
            }, 300); // 300ms debounce
        });

        // Hide results when clicking outside
        document.addEventListener('click', function(e) {
            if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
                searchResults.style.display = 'none';
            }
        });

        // Focus search on "/"
        document.addEventListener('keydown', function(e) {
            if (e.key === '/' && document.activeElement.tagName !== 'INPUT' && document.activeElement.tagName !== 'TEXTAREA') {
                e.preventDefault();
                searchInput.focus();
            }
        });
    }
</script>
@stack('scripts')
</body>
</html>
