# Dashboard Features Documentation

## Overview

The dashboard provides a comprehensive overview of your business with real-time statistics and visual charts.

## Statistics Cards

### 1. Total Products
- **Icon**: Blue box icon
- **Shows**: Total number of products in the system
- **Query**: `Product::count()`

### 2. Total Sales
- **Icon**: Green dollar sign
- **Shows**: Total revenue from completed orders
- **Query**: `Order::where('status', 'completed')->sum('total_amount')`
- **Format**: Currency with 2 decimal places

### 3. Total Orders
- **Icon**: Purple shopping bag
- **Shows**: Total number of all orders
- **Query**: `Order::count()`

### 4. Pending Orders
- **Icon**: Yellow clock
- **Shows**: Number of orders awaiting processing
- **Query**: `Order::where('status', 'pending')->count()`

### 5. Completed Orders
- **Icon**: Green checkmark
- **Shows**: Number of successfully completed orders
- **Query**: `Order::where('status', 'completed')->count()`

### 6. Cancelled Orders
- **Icon**: Red X circle
- **Shows**: Number of cancelled orders
- **Query**: `Order::where('status', 'cancelled')->count()`

## Charts

### Daily Orders Chart (Bar Chart)
- **Type**: Bar chart
- **Data**: Number of orders per day for the last 7 days
- **Color**: Blue (rgba(59, 130, 246))
- **Y-Axis**: Order count (integer steps)
- **X-Axis**: Dates (formatted as "Mon DD")

### Daily Revenue Chart (Bar Chart)
- **Type**: Bar chart
- **Data**: Total revenue per day for the last 7 days (completed orders only)
- **Color**: Green (rgba(34, 197, 94))
- **Y-Axis**: Revenue in dollars
- **X-Axis**: Dates (formatted as "Mon DD")
- **Tooltip**: Shows formatted currency

## Technical Implementation

### Controller: `DashboardController`

```php
public function index()
{
    // Fetch statistics
    $stats = [
        'total_products' => Product::count(),
        'total_sales' => Order::where('status', 'completed')->sum('total_amount'),
        'pending_orders' => Order::where('status', 'pending')->count(),
        'completed_orders' => Order::where('status', 'completed')->count(),
        'cancelled_orders' => Order::where('status', 'cancelled')->count(),
        'total_orders' => Order::count(),
    ];

    // Fetch daily data
    $dailyOrders = Order::select(...)
        ->where('created_at', '>=', Carbon::now()->subDays(7))
        ->groupBy('date')
        ->get();

    $dailyRevenue = Order::select(...)
        ->where('status', 'completed')
        ->where('created_at', '>=', Carbon::now()->subDays(7))
        ->groupBy('date')
        ->get();

    return view('dashboard', compact('stats', 'chartData'));
}
```

### View: `resources/views/dashboard.blade.php`

Uses:
- **Tailwind CSS** for styling
- **Chart.js** for charts
- **Blade templating** for data display
- **Admin layout** for consistent UI

### Route

```php
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard')
    ->middleware('auth');
```

## Chart.js Configuration

### Orders Chart
```javascript
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Dec 01', 'Dec 02', ...],
        datasets: [{
            label: 'Orders',
            data: [5, 8, 3, ...],
            backgroundColor: 'rgba(59, 130, 246, 0.5)',
            borderColor: 'rgba(59, 130, 246, 1)'
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: { beginAtZero: true, stepSize: 1 }
        }
    }
});
```

### Revenue Chart
```javascript
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Dec 01', 'Dec 02', ...],
        datasets: [{
            label: 'Revenue ($)',
            data: [150.50, 320.75, ...],
            backgroundColor: 'rgba(34, 197, 94, 0.5)',
            borderColor: 'rgba(34, 197, 94, 1)'
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: (value) => '$' + value.toFixed(2)
                }
            }
        }
    }
});
```

## Responsive Design

### Desktop (lg and above)
- Statistics: 3 columns
- Charts: 2 columns side by side

### Tablet (md)
- Statistics: 2 columns
- Charts: 2 columns side by side

### Mobile (sm and below)
- Statistics: 1 column (stacked)
- Charts: 1 column (stacked)

## Color Scheme

| Element | Color | Hex/RGB |
|---------|-------|---------|
| Total Products | Blue | #3b82f6 |
| Total Sales | Green | #22c55e |
| Total Orders | Purple | #a855f7 |
| Pending Orders | Yellow | #eab308 |
| Completed Orders | Green | #16a34a |
| Cancelled Orders | Red | #ef4444 |

## Data Refresh

Currently, data is loaded on page load. To implement real-time updates:

### Option 1: Auto-refresh
```javascript
setInterval(() => {
    location.reload();
}, 60000); // Refresh every minute
```

### Option 2: AJAX Updates
```javascript
setInterval(() => {
    fetch('/dashboard/stats')
        .then(response => response.json())
        .then(data => {
            // Update statistics
            updateStats(data);
        });
}, 30000); // Update every 30 seconds
```

### Option 3: WebSockets (Laravel Echo)
```javascript
Echo.channel('dashboard')
    .listen('OrderCreated', (e) => {
        // Update statistics in real-time
    });
```

## Customization

### Change Chart Type

To change from bar to line chart:
```javascript
type: 'line', // instead of 'bar'
```

### Change Time Range

To show last 30 days instead of 7:
```php
->where('created_at', '>=', Carbon::now()->subDays(30))
```

### Add More Statistics

1. Add to controller:
```php
$stats['new_stat'] = Model::query()->count();
```

2. Add card to view:
```blade
<div class="bg-white rounded-lg shadow p-6">
    <!-- Card content -->
</div>
```

### Add More Charts

1. Add canvas to view:
```blade
<canvas id="newChart"></canvas>
```

2. Add Chart.js initialization:
```javascript
const newChart = new Chart(ctx, { ... });
```

## Performance Optimization

### Caching Statistics

```php
$stats = Cache::remember('dashboard_stats', 300, function () {
    return [
        'total_products' => Product::count(),
        // ... other stats
    ];
});
```

### Database Indexing

Ensure indexes on:
- `orders.status`
- `orders.created_at`
- `products.is_active`

### Eager Loading

If showing related data:
```php
$orders = Order::with('items')->get();
```

## Testing

### Manual Testing
1. Visit `/dashboard`
2. Verify all statistics display correctly
3. Check charts render properly
4. Test responsive design on mobile

### Unit Testing
```php
public function test_dashboard_loads()
{
    $response = $this->actingAs($user)->get('/dashboard');
    $response->assertStatus(200);
    $response->assertViewHas('stats');
    $response->assertViewHas('chartData');
}
```

## Troubleshooting

### Charts Not Showing
- Check browser console for errors
- Verify Chart.js CDN is loading
- Ensure canvas elements have IDs

### Wrong Statistics
- Check database queries
- Verify order status values
- Check date ranges

### Slow Loading
- Add database indexes
- Implement caching
- Optimize queries

## Future Enhancements

1. **Export Reports** - PDF/Excel export
2. **Date Range Selector** - Custom date ranges
3. **More Chart Types** - Pie charts, line charts
4. **Comparison** - Compare with previous period
5. **Filters** - Filter by product, customer, etc.
6. **Real-time Updates** - WebSocket integration
7. **Notifications** - Alert on low stock, pending orders
8. **Analytics** - Customer behavior, popular products

## Access

- **URL**: `/dashboard`
- **Route Name**: `dashboard`
- **Middleware**: `auth`
- **Controller**: `DashboardController@index`
