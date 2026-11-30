<?php

namespace App\Filament\Widgets;

use App\Models\Lead;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class PipelineChart extends ChartWidget
{
    protected static ?string $heading = 'Lead Pipeline';

    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $order = ['new', 'contacted', 'qualified', 'won', 'lost'];

        $rows = Lead::query()
            ->select('status', DB::raw('count(*) as aggregate'))
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $labels = [];
        $data = [];
        foreach ($order as $status) {
            $labels[] = ucfirst($status);
            $data[] = (int) ($rows[$status] ?? 0);
        }

        return [
            'datasets' => [
                [
                    'label' => 'Leads',
                    'data' => $data,
                    'backgroundColor' => ['#3b82f6', '#f59e0b', '#8b5cf6', '#22c55e', '#ef4444'],
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
