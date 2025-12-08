@extends('layouts.admin')

@section('content')
    <!-- Page Header with Gradient -->
    <div class="mb-8">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-4xl font-bold gradient-text">Dashboard</h2>
                <p class="text-gray-600 mt-2 flex items-center">
                    <i class="fas fa-chart-line mr-2"></i>
                    Overview of your business statistics
                </p>
            </div>
            <div class="glass-effect rounded-lg p-1">
                <form method="GET" action="{{ route('dashboard') }}" class="flex items-center space-x-3">
                    <label for="date_range" class="text-sm font-medium text-gray-700 flex items-center">
                        <i class="fas fa-calendar-alt mr-2"></i>
                        Date Range:
                    </label>
                    <select name="date_range" id="date_range" onchange="this.form.submit()" 
                            class="px-4 py-2 border-2 border-purple-200 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent bg-white transition duration-200">
                        <option value="7days" {{ $dateRange == '7days' ? 'selected' : '' }}>Last 7 Days</option>
                        <option value="30days" {{ $dateRange == '30days' ? 'selected' : '' }}>Last 30 Days</option>
                        <option value="3months" {{ $dateRange == '3months' ? 'selected' : '' }}>Last 3 Months</option>
                        <option value="6months" {{ $dateRange == '6months' ? 'selected' : '' }}>Last 6 Months</option>
                        <option value="1year" {{ $dateRange == '1year' ? 'selected' : '' }}>Last 1 Year</option>
                    </select>
                </form>
            </div>
        </div>
    </div>

    <!-- Modern Statistics Cards with Gradients -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        <!-- Total Products Card -->
        <div class="glass-effect rounded-2xl p-6 hover-lift">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <p class="text-sm font-medium text-gray-600 mb-1">Total Products</p>
                    <h3 class="text-4xl font-bold text-gray-900">{{ number_format($stats['total_products']) }}</h3>
                    <p class="text-sm text-green-600 mt-2">
                        <i class="fas fa-arrow-up"></i> Active inventory
                    </p>
                </div>
                <div class="w-16 h-16 bg-gradient-to-br from-blue-400 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg transform rotate-3">
                    <i class="fas fa-box text-white text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Sales Card -->
        <div class="glass-effect rounded-2xl p-6 hover-lift">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <p class="text-sm font-medium text-gray-600 mb-1">Total Sales</p>
                    <h3 class="text-4xl font-bold bg-gradient-to-r from-green-600 to-emerald-600 bg-clip-text text-transparent">
                        ৳{{ number_format($stats['total_sales'], 2) }}
                    </h3>
                    <p class="text-sm text-green-600 mt-2">
                        <i class="fas fa-arrow-up"></i> Revenue earned
                    </p>
                </div>
                <div class="w-16 h-16 bg-gradient-to-br from-green-400 to-emerald-600 rounded-2xl flex items-center justify-center shadow-lg transform -rotate-3">
                    <i class="fas fa-dollar-sign text-white text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Orders Card -->
        <div class="glass-effect rounded-2xl p-6 hover-lift">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <p class="text-sm font-medium text-gray-600 mb-1">Total Orders</p>
                    <h3 class="text-4xl font-bold text-gray-900">{{ number_format($stats['total_orders']) }}</h3>
                    <p class="text-sm text-purple-600 mt-2">
                        <i class="fas fa-shopping-cart"></i> All time
                    </p>
                </div>
                <div class="w-16 h-16 bg-gradient-to-br from-purple-400 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg transform rotate-6">
                    <i class="fas fa-shopping-bag text-white text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Pending Orders Card -->
        <div class="glass-effect rounded-2xl p-6 hover-lift">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <p class="text-sm font-medium text-gray-600 mb-1">Pending Orders</p>
                    <h3 class="text-4xl font-bold text-gray-900">{{ number_format($stats['pending_orders']) }}</h3>
                    <p class="text-sm text-yellow-600 mt-2">
                        <i class="fas fa-clock"></i> Awaiting processing
                    </p>
                </div>
                <div class="w-16 h-16 bg-gradient-to-br from-yellow-400 to-orange-500 rounded-2xl flex items-center justify-center shadow-lg transform -rotate-6 animate-pulse-slow">
                    <i class="fas fa-hourglass-half text-white text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Completed Orders Card -->
        <div class="glass-effect rounded-2xl p-6 hover-lift">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <p class="text-sm font-medium text-gray-600 mb-1">Completed Orders</p>
                    <h3 class="text-4xl font-bold text-gray-900">{{ number_format($stats['completed_orders']) }}</h3>
                    <p class="text-sm text-green-600 mt-2">
                        <i class="fas fa-check-circle"></i> Successfully delivered
                    </p>
                </div>
                <div class="w-16 h-16 bg-gradient-to-br from-green-400 to-green-600 rounded-2xl flex items-center justify-center shadow-lg transform rotate-3">
                    <i class="fas fa-check-double text-white text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Cancelled Orders Card -->
        <div class="glass-effect rounded-2xl p-6 hover-lift">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <p class="text-sm font-medium text-gray-600 mb-1">Cancelled Orders</p>
                    <h3 class="text-4xl font-bold text-gray-900">{{ number_format($stats['cancelled_orders']) }}</h3>
                    <p class="text-sm text-red-600 mt-2">
                        <i class="fas fa-times-circle"></i> Cancelled
                    </p>
                </div>
                <div class="w-16 h-16 bg-gradient-to-br from-red-400 to-red-600 rounded-2xl flex items-center justify-center shadow-lg transform -rotate-3">
                    <i class="fas fa-ban text-white text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Orders Chart -->
        <div class="glass-effect rounded-2xl p-6 hover-lift">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-gray-900 flex items-center">
                    <i class="fas fa-chart-bar mr-2 text-blue-500"></i>
                    Orders 
                    @if($dateRange == '7days') (Last 7 Days)
                    @elseif($dateRange == '30days') (Last 30 Days)
                    @elseif($dateRange == '3months') (Last 3 Months)
                    @elseif($dateRange == '6months') (Last 6 Months)
                    @elseif($dateRange == '1year') (Last 1 Year)
                    @endif
                </h3>
                <div class="px-3 py-1 bg-blue-100 text-blue-600 rounded-full text-sm font-medium">
                    <i class="fas fa-chart-line"></i> Trending
                </div>
            </div>
            <canvas id="ordersChart" class="w-full" height="300"></canvas>
        </div>

        <!-- Revenue Chart -->
        <div class="glass-effect rounded-2xl p-6 hover-lift">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-gray-900 flex items-center">
                    <i class="fas fa-chart-area mr-2 text-green-500"></i>
                    Revenue 
                    @if($dateRange == '7days') (Last 7 Days)
                    @elseif($dateRange == '30days') (Last 30 Days)
                    @elseif($dateRange == '3months') (Last 3 Months)
                    @elseif($dateRange == '6months') (Last 6 Months)
                    @elseif($dateRange == '1year') (Last 1 Year)
                    @endif
                </h3>
                <div class="px-3 py-1 bg-green-100 text-green-600 rounded-full text-sm font-medium">
                    <i class="fas fa-arrow-up"></i> Growth
                </div>
            </div>
            <canvas id="revenueChart" class="w-full" height="300"></canvas>
        </div>
    </div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Modern Chart Configuration
    const chartOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        }
    };

    // Orders Chart with Gradient
    const ordersCtx = document.getElementById('ordersChart').getContext('2d');
    const ordersGradient = ordersCtx.createLinearGradient(0, 0, 0, 300);
    ordersGradient.addColorStop(0, 'rgba(59, 130, 246, 0.8)');
    ordersGradient.addColorStop(1, 'rgba(59, 130, 246, 0.1)');

    const ordersChart = new Chart(ordersCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($chartData['labels']) !!},
            datasets: [{
                label: 'Orders',
                data: {!! json_encode($chartData['orders']) !!},
                backgroundColor: ordersGradient,
                borderColor: 'rgba(59, 130, 246, 1)',
                borderWidth: 2,
                borderRadius: 0,
                borderSkipped: false,
            }]
        },
        options: {
            ...chartOptions,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        color: '#6b7280'
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    ticks: {
                        color: '#6b7280'
                    },
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    // Revenue Chart with Gradient
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    const revenueGradient = revenueCtx.createLinearGradient(0, 0, 0, 300);
    revenueGradient.addColorStop(0, 'rgba(34, 197, 94, 0.8)');
    revenueGradient.addColorStop(1, 'rgba(34, 197, 94, 0.1)');

    const revenueChart = new Chart(revenueCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($chartData['labels']) !!},
            datasets: [{
                label: 'Revenue (৳)',
                data: {!! json_encode($chartData['revenue']) !!},
                backgroundColor: revenueGradient,
                borderColor: 'rgba(34, 197, 94, 1)',
                borderWidth: 2,
                borderRadius: 0,
                borderSkipped: false,
            }]
        },
        options: {
            ...chartOptions,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '৳' + value.toFixed(2);
                        },
                        color: '#6b7280'
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    ticks: {
                        color: '#6b7280'
                    },
                    grid: {
                        display: false
                    }
                }
            },
            plugins: {
                ...chartOptions.plugins,
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return 'Revenue: ৳' + context.parsed.y.toFixed(2);
                        }
                    },
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    borderColor: 'rgba(34, 197, 94, 1)',
                    borderWidth: 1
                }
            }
        }
    });
</script>
@endsection
