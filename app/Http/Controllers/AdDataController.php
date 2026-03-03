<?php

namespace App\Http\Controllers;

use App\Services\CampaignMetricsAggregator;
use App\Services\MaxConnectApiException;
use App\Services\MaxConnectApiService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

class AdDataController extends Controller
{
    public function __construct(
        protected MaxConnectApiService $apiService,
        protected CampaignMetricsAggregator $aggregator,
    ) {}

    /**
     * Display aggregated campaign metrics.
     */
    public function index(Request $request): Response
    {
        try {
            $data = $this->apiService->getAdData();
            $campaigns = $data['campaigns'] ?? [];
            $totals = $this->aggregator->aggregate($campaigns);
            $metrics = $this->aggregator->formatForDisplay($totals);

            return Inertia::render('AdData/Index', [
                'metrics' => $metrics,
                'campaignCount' => count($campaigns),
                'meta' => $data['meta'] ?? null,
            ])->toResponse($request);
        } catch (MaxConnectApiException $e) {
            $inertiaResponse = Inertia::render('AdData/Index', [
                'metrics' => null,
                'campaignCount' => 0,
                'meta' => null,
                'error' => [
                    'message' => $e->getMessage(),
                    'statusCode' => $e->getStatusCode(),
                ],
            ]);

            $httpResponse = $inertiaResponse->toResponse($request);
            $status = $e->getStatusCode();
            if ($status >= 500 || $status === null) {
                $httpResponse->setStatusCode(502);
            } elseif ($status >= 400) {
                $httpResponse->setStatusCode($status);
            }

            return $httpResponse;
        }
    }
}
