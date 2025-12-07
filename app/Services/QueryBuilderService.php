// app/Services/QueryBuilderService.php

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class QueryBuilderService
{
    public function runAnalysis(array $config)
    {
        $tableName = $config['table'];
        $aggregate = $config['aggregate'];
        $aggregateField = $config['field'];
        $dateField = $config['date_field'] ?? 'created_at'; // Default to created_at

        // 1. Initialize Query Builder
        $query = DB::table($tableName);

        // 2. Apply Standard Filters (e.g., type='sell', status='final')
        foreach ($config['filters'] as $filter) {
            $query->where($filter['column'], $filter['operator'], $filter['value']);
        }

        // 3. Apply Date Range Logic
        [$startDate, $endDate] = $this->getDateRange($config['date_range']);
        $query->whereBetween($dateField, [$startDate, $endDate]);

        // 4. Calculate Total Aggregate (e.g., Total Sales)
        $total = (clone $query)->{$aggregate}($aggregateField);

        // 5. Build Chart Data (Grouping)
        $chartData = [];
        if (!empty($config['group_by'])) {
            $chartData = $this->getGroupedData((clone $query), $config['group_by'], $aggregate, $aggregateField, $dateField);
        }

        return [
            'total_amount' => (float) $total,
            'report_title' => $this->getTitle($config['date_range']),
            'chart_type' => $config['chart_type'] ?? 'table',
            'chart_data' => $chartData,
        ];
    }

    // --- Helper Methods ---

    private function getDateRange(string $range): array
    {
        $now = Carbon::now();
        switch ($range) {
            case 'this_month':
                return [$now->startOfMonth(), $now->endOfMonth()];
            case 'last_month':
                return [$now->subMonth()->startOfMonth(), $now->subMonth()->endOfMonth()];
            case 'last_week':
                return [$now->subWeek()->startOfWeek(), $now->subWeek()->endOfWeek()];
            case 'this_year':
                return [$now->startOfYear(), $now->endOfYear()];
            default:
                return [Carbon::minValue(), Carbon::maxValue()]; // Fallback
        }
    }

    private function getGroupedData($query, $groupBy, $aggregate, $aggregateField, $dateField)
    {
        switch ($groupBy) {
            case 'date_daily':
                $query->select(
                    DB::raw("DATE({$dateField}) as label"), 
                    DB::raw("{$aggregate}({$aggregateField}) as value")
                )->groupBy('label')->orderBy('label');
                break;
            case 'location_id':
                $query->join('business_locations as bl', 'bl.id', '=', $query->from . '.location_id')
                      ->select(
                          DB::raw("bl.name as label"),
                          DB::raw("{$aggregate}({$aggregateField}) as value")
                      )->groupBy('bl.name');
                break;
            // Add more group by cases here (e.g., 'category_id', 'contact_id')
            default:
                return [];
        }
        
        return $query->get()->map(fn ($item) => ['label' => $item->label, 'value' => (float) $item->value])->toArray();
    }
    
    private function getTitle(string $range): string {
        return ucfirst(str_replace('_', ' ', $range)) . " Sales Analysis";
    }
}