@extends('layouts.admin')
<style>
    select option {
        background-color: #064750;
        color: #ffffff;
        padding: 8px;
    }

    /* Dropdown Menu Z-Index */
    .dropdown-menu {
        z-index: 9999 !important;
    }
</style>
@section('content')
    <!-- Page Header with Gradient -->
    <div class="mb-8">
        <div class="page-header flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="text-5xl font-bold text-white drop-shadow-lg">Dashboard</h2>
                <p class="text-white text-opacity-90 mt-2 flex items-center text-lg">
                    <i class="fas fa-chart-line mr-2"></i>
                    Overview of your business statistics
                </p>
            </div>
            <div class="vibrant-card rounded-xl p-4" style="z-index: -0 !important">
                <form method="GET" action="{{ route('dashboard') }}" class="flex items-center space-x-3">
                    <label for="date_range" class="text-sm font-medium text-white flex items-center">
                        <i class="fas fa-calendar-alt mr-2"></i>
                        Date Range:
                    </label>
                    <select name="date_range" id="date_range" onchange="this.form.submit()"
                        class="px-4 py-2 border-2 border-white border-opacity-30 rounded-lg focus:ring-2 focus:ring-white focus:border-white bg-white bg-opacity-20 text-white transition duration-200">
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

    <!-- Modern Statistics Cards with Vibrant Colors -->
    <div class="stats-grid grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6 mb-8">
        <!-- Total Products Card -->
        <div class="vibrant-card rounded-2xl p-6 hover-lift">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <p class="text-sm font-medium text-white text-opacity-80 mb-1">Total Products</p>
                    <h3 class="text-4xl font-bold text-white">{{ number_format($stats['total_products']) }}</h3>
                    <p class="text-sm text-blue-300 mt-2">
                        <i class="fas fa-arrow-up"></i> Active inventory
                    </p>
                </div>
                <div
                    class="w-16 h-16 bg-gradient-to-br from-blue-400 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg transform rotate-3">
                    <i class="fas fa-box text-white text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Sales Card -->
        <div class="vibrant-card rounded-2xl p-6 hover-lift">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <p class="text-sm font-medium text-white text-opacity-80 mb-1">Total Sales</p>
                    <h3 class="text-4xl font-bold text-white">
                        ৳{{ number_format($stats['total_sales'], 2) }}
                    </h3>
                    <p class="text-sm text-green-300 mt-2">
                        <i class="fas fa-arrow-up"></i> Revenue earned
                    </p>
                </div>
                <div
                    class="w-16 h-16 bg-gradient-to-br from-green-400 to-emerald-600 rounded-2xl flex items-center justify-center shadow-lg transform -rotate-3">
                    <i class="fas fa-dollar-sign text-white text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Orders Card -->
        <div class="vibrant-card rounded-2xl p-6 hover-lift">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <p class="text-sm font-medium text-white text-opacity-80 mb-1">Total Orders</p>
                    <h3 class="text-4xl font-bold text-white">{{ number_format($stats['total_orders']) }}</h3>
                    <p class="text-sm text-purple-300 mt-2">
                        <i class="fas fa-shopping-cart"></i> All time
                    </p>
                </div>
                <div
                    class="w-16 h-16 bg-gradient-to-br from-purple-400 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg transform rotate-6">
                    <i class="fas fa-shopping-bag text-white text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Pending Orders Card -->
        <div class="vibrant-card rounded-2xl p-6 hover-lift">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <p class="text-sm font-medium text-white text-opacity-80 mb-1">Pending Orders</p>
                    <h3 class="text-4xl font-bold text-white">{{ number_format($stats['pending_orders']) }}</h3>
                    <p class="text-sm text-yellow-300 mt-2">
                        <i class="fas fa-clock"></i> Awaiting processing
                    </p>
                </div>
                <div
                    class="w-16 h-16 bg-gradient-to-br from-yellow-400 to-orange-500 rounded-2xl flex items-center justify-center shadow-lg transform -rotate-6 animate-pulse-slow">
                    <i class="fas fa-hourglass-half text-white text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Completed Orders Card -->
        <div class="vibrant-card rounded-2xl p-6 hover-lift">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <p class="text-sm font-medium text-white text-opacity-80 mb-1">Completed Orders</p>
                    <h3 class="text-4xl font-bold text-white">{{ number_format($stats['completed_orders']) }}</h3>
                    <p class="text-sm text-green-300 mt-2">
                        <i class="fas fa-check-circle"></i> Successfully delivered
                    </p>
                </div>
                <div
                    class="w-16 h-16 bg-gradient-to-br from-green-400 to-green-600 rounded-2xl flex items-center justify-center shadow-lg transform rotate-3">
                    <i class="fas fa-check-double text-white text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Cancelled Orders Card -->
        <div class="vibrant-card rounded-2xl p-6 hover-lift">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <p class="text-sm font-medium text-white text-opacity-80 mb-1">Cancelled Orders</p>
                    <h3 class="text-4xl font-bold text-white">{{ number_format($stats['cancelled_orders']) }}</h3>
                    <p class="text-sm text-red-300 mt-2">
                        <i class="fas fa-times-circle"></i> Cancelled
                    </p>
                </div>
                <div
                    class="w-16 h-16 bg-gradient-to-br from-red-400 to-red-600 rounded-2xl flex items-center justify-center shadow-lg transform -rotate-3">
                    <i class="fas fa-ban text-white text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="charts-grid grid grid-cols-1 lg:grid-cols-2 gap-4 md:gap-6">
        <!-- Orders Chart -->
        <div class="vibrant-card rounded-2xl p-6 hover-lift">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-white flex items-center">
                    <i class="fas fa-chart-bar mr-2 text-blue-300"></i>
                    Orders
                    @if ($dateRange == '7days')
                        (Last 7 Days)
                    @elseif($dateRange == '30days')
                        (Last 30 Days)
                    @elseif($dateRange == '3months')
                        (Last 3 Months)
                    @elseif($dateRange == '6months')
                        (Last 6 Months)
                    @elseif($dateRange == '1year')
                        (Last 1 Year)
                    @endif
                </h3>
                <div class="px-3 py-1 bg-blue-500 bg-opacity-30 text-blue-200 rounded-full text-sm font-medium">
                    <i class="fas fa-chart-line"></i> Trending
                </div>
            </div>
            <div style="height: 300px;">
                <canvas id="ordersChart"></canvas>
            </div>
        </div>

        <!-- Revenue Chart -->
        <div class="vibrant-card rounded-2xl p-6 hover-lift">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-white flex items-center">
                    <i class="fas fa-chart-area mr-2 text-green-300"></i>
                    Revenue
                    @if ($dateRange == '7days')
                        (Last 7 Days)
                    @elseif($dateRange == '30days')
                        (Last 30 Days)
                    @elseif($dateRange == '3months')
                        (Last 3 Months)
                    @elseif($dateRange == '6months')
                        (Last 6 Months)
                    @elseif($dateRange == '1year')
                        (Last 1 Year)
                    @endif
                </h3>
                <div class="px-3 py-1 bg-green-500 bg-opacity-30 text-green-200 rounded-full text-sm font-medium">
                    <i class="fas fa-arrow-up"></i> Growth
                </div>
            </div>
            <div style="height: 300px;">
                <canvas id="revenueChart"></canvas>
            </div>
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
        ordersGradient.addColorStop(0, 'rgba(96, 165, 250, 0.9)');
        ordersGradient.addColorStop(1, 'rgba(59, 130, 246, 0.3)');

        const ordersChart = new Chart(ordersCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($chartData['labels']) !!},
                datasets: [{
                    label: 'Orders',
                    data: {!! json_encode($chartData['orders']) !!},
                    backgroundColor: ordersGradient,
                    borderColor: 'rgba(147, 197, 253, 1)',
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
                            color: 'rgba(255, 255, 255, 0.8)',
                            font: {
                                size: 12,
                                weight: '500'
                            }
                        },
                        grid: {
                            color: 'rgba(255, 255, 255, 0.1)',
                            drawBorder: false
                        }
                    },
                    x: {
                        ticks: {
                            color: 'rgba(255, 255, 255, 0.8)',
                            font: {
                                size: 11
                            }
                        },
                        grid: {
                            display: false
                        }
                    }
                },
                plugins: {
                    ...chartOptions.plugins,
                    tooltip: {
                        backgroundColor: 'rgba(30, 41, 59, 0.95)',
                        titleColor: '#fff',
                        bodyColor: '#93c5fd',
                        padding: 12,
                        borderColor: 'rgba(147, 197, 253, 0.5)',
                        borderWidth: 1,
                        cornerRadius: 0
                    }
                }
            }
        });

        // Revenue Chart with Gradient
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        const revenueGradient = revenueCtx.createLinearGradient(0, 0, 0, 300);
        revenueGradient.addColorStop(0, 'rgba(74, 222, 128, 0.9)');
        revenueGradient.addColorStop(1, 'rgba(34, 197, 94, 0.3)');

        const revenueChart = new Chart(revenueCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($chartData['labels']) !!},
                datasets: [{
                    label: 'Revenue (৳)',
                    data: {!! json_encode($chartData['revenue']) !!},
                    backgroundColor: revenueGradient,
                    borderColor: 'rgba(134, 239, 172, 1)',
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
                            color: 'rgba(255, 255, 255, 0.8)',
                            font: {
                                size: 12,
                                weight: '500'
                            }
                        },
                        grid: {
                            color: 'rgba(255, 255, 255, 0.1)',
                            drawBorder: false
                        }
                    },
                    x: {
                        ticks: {
                            color: 'rgba(255, 255, 255, 0.8)',
                            font: {
                                size: 11
                            }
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
                        backgroundColor: 'rgba(30, 41, 59, 0.95)',
                        titleColor: '#fff',
                        bodyColor: '#86efac',
                        padding: 12,
                        borderColor: 'rgba(134, 239, 172, 0.5)',
                        borderWidth: 1,
                        cornerRadius: 0
                    }
                }
            }
        });
    </script>
@endsection
