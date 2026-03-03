<?php

namespace App\Services;

class CampaignMetricsAggregator
{
    protected static array $metricKeys = [
        'budget',
        'impressions',
        'clicks',
        'conversions',
        'users',
        'sessions',
    ];

    /**
     * Aggregate metrics from campaigns array.
     *
     * @param  array<int, array{budget?: int, impressions?: int, clicks?: int, conversions?: int, users?: int, sessions?: int}>  $campaigns
     * @return array<string, int>
     */
    public function aggregate(array $campaigns): array
    {
        $totals = array_fill_keys(self::$metricKeys, 0);

        foreach ($campaigns as $campaign) {
            foreach (self::$metricKeys as $key) {
                $value = $campaign[$key] ?? 0;
                $totals[$key] += is_numeric($value) ? (int) $value : 0;
            }
        }

        return $totals;
    }

    /**
     * Format metrics for display (e.g. number formatting).
     *
     * @param  array<string, int>  $totals
     * @return array<string, array{value: int, formatted: string}>
     */
    public function formatForDisplay(array $totals): array
    {
        $formatted = [];
        foreach ($totals as $key => $value) {
            $formatted[$key] = [
                'value' => $value,
                'formatted' => number_format($value),
            ];
        }
        return $formatted;
    }
}
