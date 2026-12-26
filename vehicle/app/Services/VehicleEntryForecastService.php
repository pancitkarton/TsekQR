<?php

namespace App\Services;

use App\Enums\AccessEventType;
use App\Enums\VerificationOutcome;
use App\Models\AccessLog;

class VehicleEntryForecastService
{
    public function presentationSampleCounts(): array
    {
        return [
            ['month' => 'Aug sample', 'actual' => 420],
            ['month' => 'Sep sample', 'actual' => 460],
            ['month' => 'Oct sample', 'actual' => 450],
            ['month' => 'Nov sample', 'actual' => 430],
            ['month' => 'Dec sample', 'actual' => 210],
        ];
    }

    public function forecast(array $monthlyCounts, float $alpha = 0.3): array
    {
        $monthlyCounts = array_values($monthlyCounts);

        $monthlyCounts = array_values(array_map(
            fn (array|int|float $row, int $index): array => is_array($row)
                ? [
                    'month' => (string) ($row['month'] ?? 'Month '.($index + 1)),
                    'actual' => (float) ($row['actual'] ?? $row['count'] ?? 0),
                ]
                : [
                    'month' => 'Month '.($index + 1),
                    'actual' => (float) $row,
                ],
            $monthlyCounts,
            array_keys($monthlyCounts),
        ));

        if ($monthlyCounts === []) {
            return [
                'series' => [],
                'next_prediction' => 0,
                'mae' => null,
                'mape' => null,
                'advisory' => 'Normal campus vehicle volume projected: Standard gate monitoring operations are sufficient.',
                'level' => 'normal',
                'has_data' => false,
                'alpha' => $alpha,
                'chart_max' => 1,
            ];
        }

        $forecast = $monthlyCounts[0]['actual'];
        $series = [];
        $absoluteErrors = [];
        $percentageErrors = [];
        $hasData = array_sum(array_column($monthlyCounts, 'actual')) > 0;

        foreach ($monthlyCounts as $row) {
            $actual = $row['actual'];
            $error = $actual - $forecast;
            $series[] = [
                'month' => $row['month'],
                'actual' => (int) $actual,
                'forecast' => round($forecast, 1),
                'error' => round($error, 1),
            ];
            $absoluteErrors[] = abs($error);

            if ($actual !== 0.0) {
                $percentageErrors[] = abs($error) / abs($actual) * 100;
            }

            $forecast = ($alpha * $actual) + ((1 - $alpha) * $forecast);
        }

        $nextPrediction = (int) round($forecast);
        $average = array_sum(array_column($monthlyCounts, 'actual')) / count($monthlyCounts);

        if ($nextPrediction < ($average * 0.7)) {
            $advisory = 'Low campus vehicle traffic projected: Suitable window for facility maintenance or campus events.';
            $level = 'low';
        } elseif ($nextPrediction > ($average * 1.15)) {
            $advisory = 'High campus vehicle traffic projected: Recommend assigning extra security personnel at the gate.';
            $level = 'high';
        } else {
            $advisory = 'Normal campus vehicle volume projected: Standard gate monitoring operations are sufficient.';
            $level = 'normal';
        }

        return [
            'series' => $series,
            'next_prediction' => $nextPrediction,
            'mae' => $hasData ? round(array_sum($absoluteErrors) / count($absoluteErrors), 1) : null,
            'mape' => $hasData && $percentageErrors !== []
                ? round(array_sum($percentageErrors) / count($percentageErrors), 1)
                : null,
            'advisory' => $advisory,
            'level' => $level,
            'has_data' => $hasData,
            'alpha' => $alpha,
            'chart_max' => max(1, $nextPrediction, ...array_map(
                fn (array $point): float => max($point['actual'], $point['forecast']),
                $series,
            )),
        ];
    }

    public function monthlyEntryCounts(int $months = 6): array
    {
        $currentMonthStart = now()->startOfMonth();
        $periodStart = $currentMonthStart->copy();
        $periodStart = $periodStart->subMonths(max(1, $months));

        $logs = AccessLog::query()
            ->where('event_type', AccessEventType::Entry->value)
            ->where('verification_outcome', VerificationOutcome::Allowed->value)
            ->where('scanned_at', '>=', $periodStart)
            ->where('scanned_at', '<', $currentMonthStart)
            ->orderBy('scanned_at')
            ->get(['scanned_at']);

        $monthlyCounts = $logs
            ->groupBy(fn (AccessLog $log): string => $log->scanned_at->format('Y-m'))
            ->sortKeys();

        $counts = [];
        for ($month = $periodStart->copy(); $month < $currentMonthStart; $month = $month->addMonth()) {
            $monthKey = $month->format('Y-m');
            $counts[] = [
                'month' => $month->format('M Y'),
                'actual' => $monthlyCounts->get($monthKey, collect())->count(),
            ];
        }

        return $counts;
    }
}
