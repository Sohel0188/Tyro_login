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
    
    <style>
        /* DataTables Customization for Tailwind */
        .dataTables_wrapper .dataTables_length select {
            padding-right: 2rem;
            background-color: #fff;
            border-color: #d1d5db;
            border-radius: 0.375rem;
        }
        .dataTables_wrapper .dataTables_filter input {
            padding: 0.5rem;
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            margin-left: 0.5rem;
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-white shadow-md min-h-screen hidden md:block">
            <div class="p-6">
                <h1 class="text-2xl font-bold text-gray-900">{{ config('app.name') }}</h1>
            </div>
            <nav class="mt-6 px-4 space-y-2">
                <a href="{{ url('/dashboard') }}" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-100 text-gray-700 font-medium">
                    Dashboard
                </a>
                <a href="{{ route('orders.index') }}" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-100 text-gray-700 font-medium">
                    Orders
                </a>
                
                <!-- Product Menu -->
                <div x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center justify-between w-full py-2.5 px-4 rounded transition duration-200 hover:bg-gray-100 text-gray-700 font-medium">
                        <span>Product</span>
                        <svg class="w-4 h-4 transition-transform duration-200" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div x-show="open" x-transition class="pl-4 mt-2 space-y-1">
                        <a href="{{ route('products.index') }}" class="block py-2 px-4 rounded text-sm text-gray-600 hover:bg-gray-100 hover:text-gray-900">
                            Add Product
                        </a>
                        <a href="{{ route('products.index') }}" class="block py-2 px-4 rounded text-sm text-gray-600 hover:bg-gray-100 hover:text-gray-900">
                            All Product
                        </a>
                    </div>
                </div>
            </nav>
        </aside>

        <!-- Main Content Wrapper -->
        <div class="flex-1 flex flex-col">
            <!-- Top Navigation -->
            <nav class="bg-white shadow-sm">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between h-16">
                        <!-- Mobile Hamburger -->
                        <div class="flex items-center md:hidden">
                            <h1 class="text-xl font-bold text-gray-900">{{ config('app.name') }}</h1>
                        </div>
                        
                        <div class="flex items-center space-x-4 ml-auto">
                            <span class="text-gray-700">Welcome, {{ Auth::user()->name }}</span>
                            <a href="{{ route('profile.index') }}" class="text-blue-600 hover:text-blue-800">Profile</a>
                            <button onclick="confirmLogout()" class="text-gray-700 hover:text-red-600">Logout</button>
                        </div>
                    </div>
                </div>
            </nav>
    
            <!-- Main Content -->
            <main class="flex-1 overflow-y-auto p-6">
                <div class="max-w-7xl mx-auto">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <!-- Success Message -->
    @if(session('success'))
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
    </script>
    
    @yield('scripts')
</body>
</html>