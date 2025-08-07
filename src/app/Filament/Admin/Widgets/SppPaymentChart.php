<?php

namespace App\Filament\Admin\Widgets;

use App\Models\SppPayment;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class SppPaymentChart extends ChartWidget
{
    protected static ?string $heading = 'Grafik Pembayaran SPP';
    protected static ?int $sort = 1; // posisi widget di dashboard

    protected function getData(): array
    {
        // Ambil total pembayaran per bulan
        $payments = SppPayment::selectRaw('MONTH(paid_at) as month, SUM(amount) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month');

        // Buat label bulan (Jan, Feb, dst)
        $labels = [];
        $data = [];

        for ($i = 1; $i <= 12; $i++) {
            $labels[] = date('M', mktime(0, 0, 0, $i, 10)); // Jan, Feb, dst
            $data[] = $payments[$i] ?? 0;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Total Pembayaran',
                    'data' => $data,
                    'fill' => 'true',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line'; // bisa juga: 'bar', 'pie', dll
    }
}
