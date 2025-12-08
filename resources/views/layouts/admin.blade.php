<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - {{ config('app.name') }}</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <!-- jQuery (Required for DataTables) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* Modern Gradient Background */
        body {

            background: linear-gradient(353deg, #000000 0%, #005878 100%);
            background-attachment: fixed;
        }

        /* Glassmorphism Effect */
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* Dark Glass Effect for Dashboard Cards */
        .dark-glass {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Vibrant Card Effect */
        .vibrant-card {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.05));
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
        }

        .dropdown-menu-header{
            z-index: 9999 !important;
        }

        /* Sidebar Gradient */
        .sidebar-gradient {
            /* background: linear-gradient(180deg, #1e3a8a 0%, #3b82f6 100%); */
            background: linear-gradient(180deg, #014a54 0%, #115aa3 100%);
        }

        /* Active Menu Item */
        .menu-active {
            background: rgba(255, 255, 255, 0.2);
            border-left: 4px solid #fbbf24;
        }

        /* Hover Effects */
        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        /* DataTables Modern Styling */
        .dataTables_wrapper .dataTables_length select {
            padding: 0.5rem 2rem 0.5rem 0.75rem;
            background-color: #134046;
            border: 2px solid #e5e7eb;
            border-radius: 0.5rem;
            transition: all 0.3s;
        }

        .dataTables_wrapper .dataTables_length select:focus {
            border-color: #3b82f6;
            outline: none;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .dataTables_wrapper .dataTables_filter input {
            padding: 0.5rem 1rem;
            border: 2px solid #e5e7eb;
            border-radius: 0.5rem;
            margin-left: 0.5rem;
            transition: all 0.3s;
        }

        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: #3b82f6;
            outline: none;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        /* Animated Gradient Text */
        .gradient-text {
            background: linear-gradient(90deg, #667eea, #764ba2, #f093fb);
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: gradient 3s ease infinite;
        }

        @keyframes gradient {

            0%,
            100% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }
        }

        /* Pulse Animation */
        @keyframes pulse-slow {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.8;
            }
        }

        .animate-pulse-slow {
            animation: pulse-slow 3s ease-in-out infinite;
        }

        /* User Dropdown - Highest Z-Index to appear above everything */
        .user-dropdown-container {
            position: relative;
            z-index: 99999 !important;
        }

        .dropdown-menu-header {
            position: absolute !important;
            z-index: 999999 !important;
        }

        /* Navigation Bar - High Z-Index */
        nav.glass-effect {
            position: relative !important;
            z-index: 9999 !important;
        }

        /* DataTables White Text Styling */
        #ordersTable tbody tr,
        #productsTable tbody tr {
            color: white !important;
        }

        #ordersTable tbody td,
        #productsTable tbody td {
            color: white !important;
            border-color: rgba(255, 255, 255, 0.1) !important;
        }

        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter,
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_paginate {
            color: white !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            color: white !important;
            background: rgba(255, 255, 255, 0.1) !important;
            border: 1px solid rgba(255, 255, 255, 0.2) !important;
            border-radius: 0.5rem;
            margin: 0 0.25rem;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            color: white !important;
            background: rgba(255, 255, 255, 0.2) !important;
            border-color: rgba(255, 255, 255, 0.3) !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            color: white !important;
            background: rgba(59, 130, 246, 0.6) !important;
            border-color: rgba(59, 130, 246, 0.8) !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
            color: rgba(255, 255, 255, 0.3) !important;
        }

        /* Profile Form Styling */
        .vibrant-card input::placeholder {
            color: rgba(255, 255, 255, 0.5) !important;
        }

        .vibrant-card label {
            color: white !important;
        }

        .vibrant-card p {
            color: rgba(255, 255, 255, 0.8) !important;
        }

        .vibrant-card h2,
        .vibrant-card h3 {
            color: white !important;
        }

        .vibrant-card button {
            color: white !important;
        }

        /* Select Dropdown Options */
        select option {
            background-color: #1e293b;
            color: white;
            padding: 8px;
        }

        /* Scrollbar Styling */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, #764ba2 0%, #667eea 100%);
        }

        /* Mobile Responsive Styles */
        @media (max-width: 768px) {
            .sidebar-gradient {
                position: fixed;
                left: 0;
                top: 0;
                transform: translateX(-100%);
                transition: transform 0.3s ease-in-out;
                z-index: 9999;
                height: 100vh;
                width: 16rem;
            }

            .sidebar-gradient.active {
                transform: translateX(0);
            }

            .mobile-overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, 0.7);
                z-index: 9998;
                backdrop-filter: blur(2px);
            }

            .mobile-overlay.active {
                display: block;
            }

            /* Adjust card grid for mobile */
            .stats-grid {
                grid-template-columns: 1fr !important;
            }

            /* Adjust chart grid for mobile */
            .charts-grid {
                grid-template-columns: 1fr !important;
            }

            /* Make tables scrollable on mobile */
            .table-container {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            /* Adjust action buttons for mobile */
            .action-buttons {
                flex-direction: column !important;
                gap: 0.5rem !important;
            }

            .action-buttons button,
            .action-buttons a {
                width: 100% !important;
                justify-content: center !important;
            }

            /* Adjust page headers for mobile */
            .page-header {
                flex-direction: column !important;
                align-items: flex-start !important;
                gap: 1rem !important;
            }

            .page-header > div:last-child {
                width: 100%;
            }

            /* Adjust form inputs for mobile */
            .vibrant-card input,
            .vibrant-card select,
            .vibrant-card button {
                font-size: 16px !important; /* Prevents zoom on iOS */
            }

            /* Adjust DataTables for mobile */
            .dataTables_wrapper .dataTables_length,
            .dataTables_wrapper .dataTables_filter {
                float: none !important;
                text-align: left !important;
                margin-bottom: 1rem !important;
            }

            .dataTables_wrapper .dataTables_info,
            .dataTables_wrapper .dataTables_paginate {
                float: none !important;
                text-align: center !important;
                margin-top: 1rem !important;
            }
        }

        /* Tablet Responsive */
        @media (min-width: 769px) and (max-width: 1024px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr) !important;
            }
        }

        /* Custom Max Width */
        .max-w-7xl {
            max-width: 100rem !important;
        }
    </style>
</head>

<body>
    <!-- Mobile Overlay -->
    <div id="mobileOverlay" class="mobile-overlay" onclick="toggleMobileSidebar()"></div>

    <div class="min-h-screen flex">
        <!-- Modern Sidebar with Gradient -->
        <aside id="sidebar" class="w-64 sidebar-gradient shadow-2xl min-h-screen md:block">
            <!-- Logo Section with Close Button -->
            <div class="p-6 border-b border-white border-opacity-20">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div
                            class="w-10 h-10 bg-gradient-to-br from-yellow-400 to-orange-500 rounded-lg flex items-center justify-center shadow-lg">
                            <i class="fas fa-chart-line text-white text-xl"></i>
                        </div>
                        <h1 class="text-2xl font-bold text-white">{{ config('app.name') }}</h1>
                    </div>
                    <!-- Close Button (Mobile Only) -->
                    <button onclick="toggleMobileSidebar()" 
                            class="md:hidden text-white hover:bg-white hover:bg-opacity-20 p-2 rounded-lg transition duration-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Navigation Menu -->
            <nav class="mt-6 px-3 space-y-1">
                <!-- Dashboard -->
                <a href="{{ url('/dashboard') }}"
                    class="flex items-center space-x-3 py-3 px-4 rounded-lg transition duration-200 hover:bg-white hover:bg-opacity-10 text-white font-medium {{ request()->is('dashboard') ? 'menu-active' : '' }}">
                    <i class="fas fa-home w-5"></i>
                    <span>Dashboard</span>
                </a>

                <!-- Orders -->
                <a href="{{ route('orders.index') }}"
                    class="flex items-center space-x-3 py-3 px-4 rounded-lg transition duration-200 hover:bg-white hover:bg-opacity-10 text-white font-medium {{ request()->is('orders*') ? 'menu-active' : '' }}">
                    <i class="fas fa-shopping-cart w-5"></i>
                    <span>Orders</span>
                </a>

                <!-- Products Menu -->
                <div x-data="{ open: {{ request()->is('products*') ? 'true' : 'false' }} }">
                    <button @click="open = !open"
                        class="flex items-center justify-between w-full py-3 px-4 rounded-lg transition duration-200 hover:bg-white hover:bg-opacity-10 text-white font-medium {{ request()->is('products*') ? 'menu-active' : '' }}">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-box w-5"></i>
                            <span>Products</span>
                        </div>
                        <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': open }"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </button>
                    <div x-show="open" x-transition class="pl-8 mt-1 space-y-1">
                        <a href="{{ route('products.index') }}"
                            class="flex items-center space-x-2 py-2 px-4 rounded-lg text-sm text-white text-opacity-80 hover:text-opacity-100 hover:bg-white hover:bg-opacity-10 transition duration-200">
                            <i class="fas fa-plus-circle w-4"></i>
                            <span>Add Product</span>
                        </a>
                        <a href="{{ route('products.index') }}"
                            class="flex items-center space-x-2 py-2 px-4 rounded-lg text-sm text-white text-opacity-80 hover:text-opacity-100 hover:bg-white hover:bg-opacity-10 transition duration-200">
                            <i class="fas fa-list w-4"></i>
                            <span>All Products</span>
                        </a>
                    </div>
                </div>

                <!-- Profile -->
                <a href="{{ route('profile.index') }}"
                    class="flex items-center space-x-3 py-3 px-4 rounded-lg transition duration-200 hover:bg-white hover:bg-opacity-10 text-white font-medium {{ request()->is('profile*') ? 'menu-active' : '' }}">
                    <i class="fas fa-user-circle w-5"></i>
                    <span>Profile</span>
                </a>
            </nav>

            <!-- User Info at Bottom -->
            <div class="absolute bottom-0 left-0 right-0 p-4 border-white border-opacity-20">
                <div class="flex items-center space-x-3 text-white">
                    <div
                        class="w-10 h-10 bg-gradient-to-br from-pink-400 to-purple-500 rounded-full flex items-center justify-center font-bold">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-white text-opacity-70">Administrator</p>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content Wrapper -->
        <div class="flex-1 flex flex-col">
            <!-- Modern Top Navigation with Glass Effect -->
            <nav class="glass-effect shadow-lg">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between items-center h-16 w-full">
                        <!-- Mobile Hamburger & Logo -->
                        <div class="flex items-center md:hidden space-x-3">
                            <button onclick="toggleMobileSidebar()" 
                                    type="button"
                                    class="p-2 text-gray-700 hover:text-purple-600 hover:bg-purple-50 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 transition duration-200">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                                </svg>
                            </button>
                            <h1 class="text-lg font-bold gradient-text">{{ config('app.name') }}</h1>
                        </div>

                        <!-- Spacer for desktop (pushes user menu to right) -->
                        <div class="flex-1 hidden md:block"></div>

                        <!-- User Menu (Right Side) -->
                        <div class="flex items-center space-x-4 md:space-x-6">
                            <!-- Notifications -->
                           

                            <!-- User Dropdown -->
                            <div x-data="{ open: false }" class="user-dropdown-container">
                                <button @click="open = !open"
                                    class="flex items-center space-x-3 text-gray-700 hover:text-purple-600 transition duration-200">
                                    <div
                                        class="w-8 h-8 bg-gradient-to-br from-purple-400 to-pink-500 rounded-full flex items-center justify-center text-white font-bold text-sm">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </div>
                                    <span class="font-medium hidden sm:block">{{ Auth::user()->name }}</span>
                                    <i class="fas fa-chevron-down text-sm"></i>
                                </button>

                                <!-- Dropdown Menu -->
                                <div x-show="open" @click.away="open = false" x-transition
                                    class="dropdown-menu-header bg-white rounded-lg shadow-2xl py-2 w-48"
                                     style="position: absolute !important; right: 0 !important; margin-top: 0.5rem !important; z-index: 999999 !important;">
                                    <a href="{{ route('profile.index') }}"
                                        class="flex items-center space-x-2 px-4 py-2 text-gray-700 hover:bg-purple-50 hover:text-purple-600 transition duration-200">
                                        <i class="fas fa-user-circle w-5"></i>
                                        <span>Profile</span>
                                    </a>
        
                                    <hr class="my-2">
                                    <button onclick="confirmLogout()"
                                        class="flex items-center space-x-2 w-full px-4 py-2 text-red-600 hover:bg-red-50 transition duration-200">
                                        <i class="fas fa-sign-out-alt w-5"></i>
                                        <span>Logout</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Main Content with Padding -->
            <main class="flex-1 overflow-y-auto p-6">
                <div class="max-w-7xl mx-auto">
                    @yield('content')
                </div>
            </main>

            <!-- Footer -->
            {{-- <footer class="glass-effect py-4 mt-auto">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between items-center text-sm text-gray-600">
                        <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
                        <p>Made with <i class="fas fa-heart text-red-500"></i> by Your Team</p>
                    </div>
                </div>
            </footer> --}}
        </div>
    </div>

    <!-- Success Message -->
    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: '{{ session('success') }}',
                confirmButtonColor: '#3b82f6',
                timer: 3000,
                timerProgressBar: true
            });
        </script>
    @endif

    <!-- Logout Confirmation -->
    <script>
        function confirmLogout() {
            Swal.fire({
                title: 'Logout?',
                text: "Are you sure you want to logout?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, logout',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = '{{ route('tyro-login.logout') }}';

                    const csrfToken = document.createElement('input');
                    csrfToken.type = 'hidden';
                    csrfToken.name = '_token';
                    csrfToken.value = '{{ csrf_token() }}';

                    form.appendChild(csrfToken);
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }

        // Mobile Sidebar Toggle
        function toggleMobileSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('mobileOverlay');
            
            if (sidebar && overlay) {
                sidebar.classList.toggle('active');
                overlay.classList.toggle('active');
                
                // Prevent body scroll when sidebar is open
                if (sidebar.classList.contains('active')) {
                    document.body.style.overflow = 'hidden';
                } else {
                    document.body.style.overflow = '';
                }
            }
        }

        // Close sidebar when clicking on a link (mobile)
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('mobileOverlay');
            
            // Close sidebar on overlay click
            if (overlay) {
                overlay.addEventListener('click', function() {
                    toggleMobileSidebar();
                });
            }
            
            // Close sidebar when clicking on a link (mobile)
            if (window.innerWidth < 768 && sidebar) {
                const sidebarLinks = sidebar.querySelectorAll('a');
                sidebarLinks.forEach(link => {
                    link.addEventListener('click', function() {
                        setTimeout(() => {
                            toggleMobileSidebar();
                        }, 200);
                    });
                });
            }
        });
    </script>

    @yield('scripts')
</body>

</html>
