<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class TicketsChart extends ChartWidget
{
    protected ?string $heading = 'Tickets By User';

    protected static ?int $sort = -1;

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Total Tickets',
                    'data' => [234, 310, 280, 450, 420, 390, 410, 430, 480, 520, 460, 440],
                    'backgroundColor' => 'rgba(59, 130, 246, 0.1)', 
                    'borderColor' => '#3b82f6',
                    'borderWidth' => 4,
                    'fill' => true,
                    'tension' => 0.4,
                    'pointRadius' => 0,
                    'pointHoverRadius' => 10,
                    'pointBackgroundColor' => '#3b82f6',
                    'pointBorderColor' => '#fff',
                    'pointBorderWidth' => 4,
                ],
            ],
            'labels' => ['Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec', 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => false,
                ],
            ],
            'scales' => [
                'y' => [
                    'grid' => [
                        'display' => false,
                    ],
                    'display' => false,
                ],
                'x' => [
                    'grid' => [
                        'display' => false,
                    ],
                    'ticks' => [
                        'color' => '#94a3b8',
                        'font' => [
                            'family' => 'Inter',
                            'weight' => '600',
                        ],
                    ],
                ],
            ],
        ];
    }
    
    // Customizing the chart with JS for gradients
    protected function getExtraAlpineAttributes(): array
    {
        return [
            'x-on:load-chart.window' => '
                const chart = $event.detail.chart;
                const ctx = chart.ctx;
                const gradient = ctx.createLinearGradient(0, 0, 0, 400);
                gradient.addColorStop(0, "rgba(59, 130, 246, 1)"); // Blue 500
                gradient.addColorStop(1, "rgba(59, 130, 246, 0.2)");
                
                chart.data.datasets[0].backgroundColor = gradient;
                chart.update();
            ',
        ];
    }
}
