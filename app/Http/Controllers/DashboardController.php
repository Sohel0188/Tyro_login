<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Get date range from request, default to last 7 days
        $dateRange = $request->get('date_range', '7days');
        $days = $this->getDaysFromRange($dateRange);

        // Statistics
        $stats = [
            'total_products' => Product::count(),
            'total_sales' => Order::where('status', 'completed')->sum('total_amount'),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'completed_orders' => Order::where('status', 'completed')->count(),
            'cancelled_orders' => Order::where('status', 'cancelled')->count(),
            'total_orders' => Order::count(),
        ];

        // Daily orders for the selected date range
        $dailyOrders = Order::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(*) as count')
        )
            ->where('created_at', '>=', Carbon::now()->subDays($days))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        // Daily revenue for the selected date range
        $dailyRevenue = Order::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(total_amount) as revenue')
        )
            ->where('status', 'completed')
            ->where('created_at', '>=', Carbon::now()->subDays($days))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        // Prepare chart data
        $chartData = $this->prepareChartData($dailyOrders, $dailyRevenue, $days);

        return view('dashboard', compact('stats', 'chartData', 'dateRange'));
    }

    private function getDaysFromRange($range)
    {
        return match ($range) {
            '7days' => 7,
            '30days' => 30,
            '3months' => 90,
            '6months' => 180,
            '1year' => 365,
            default => 7,
        };
    }

    private function prepareChartData($dailyOrders, $dailyRevenue, $days)
    {
        $labels = [];
        $ordersData = [];
        $revenueData = [];

        // Determine date format based on range
        $dateFormat = $days <= 30 ? 'M d' : 'M Y';

        // Get data for the specified number of days
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            $labels[] = Carbon::now()->subDays($i)->format($dateFormat);

            // Find orders for this date
            $orderCount = $dailyOrders->firstWhere('date', $date)?->count ?? 0;
            $ordersData[] = $orderCount;

            // Find revenue for this date
            $revenue = $dailyRevenue->firstWhere('date', $date)?->revenue ?? 0;
            $revenueData[] = round($revenue, 2);
        }

        // For longer ranges, aggregate by week or month
        if ($days > 30) {
            return $this->aggregateData($labels, $ordersData, $revenueData, $days);
        }

        return [
            'labels' => $labels,
            'orders' => $ordersData,
            'revenue' => $revenueData,
        ];
    }

    private function aggregateData($labels, $ordersData, $revenueData, $days)
    {
        if ($days <= 90) {
            // Aggregate by week for 3 months
            return $this->aggregateByWeek($labels, $ordersData, $revenueData);
        } else {
            // Aggregate by month for 6 months and 1 year
            return $this->aggregateByMonth($labels, $ordersData, $revenueData);
        }
    }

    private function aggregateByWeek($labels, $ordersData, $revenueData)
    {
        $weekLabels = [];
        $weekOrders = [];
        $weekRevenue = [];

        $chunkSize = 7;
        $chunks = array_chunk($labels, $chunkSize);
        $orderChunks = array_chunk($ordersData, $chunkSize);
        $revenueChunks = array_chunk($revenueData, $chunkSize);

        foreach ($chunks as $index => $chunk) {
            $weekLabels[] = 'Week ' . ($index + 1);
            $weekOrders[] = array_sum($orderChunks[$index]);
            $weekRevenue[] = array_sum($revenueChunks[$index]);
        }

        return [
            'labels' => $weekLabels,
            'orders' => $weekOrders,
            'revenue' => $weekRevenue,
        ];
    }

    private function aggregateByMonth($labels, $ordersData, $revenueData)
    {
        $monthLabels = [];
        $monthOrders = [];
        $monthRevenue = [];

        $chunkSize = 30;
        $chunks = array_chunk($labels, $chunkSize);
        $orderChunks = array_chunk($ordersData, $chunkSize);
        $revenueChunks = array_chunk($revenueData, $chunkSize);

        foreach ($chunks as $index => $chunk) {
            $monthLabels[] = $chunk[0] ?? 'Month ' . ($index + 1);
            $monthOrders[] = array_sum($orderChunks[$index]);
            $monthRevenue[] = array_sum($revenueChunks[$index]);
        }

        return [
            'labels' => $monthLabels,
            'orders' => $monthOrders,
            'revenue' => $monthRevenue,
        ];
    }
}
