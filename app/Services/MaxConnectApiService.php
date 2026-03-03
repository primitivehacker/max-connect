<?php

namespace App\Services;

use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MaxConnectApiService
{
    public function __construct(
        protected string $baseUrl,
        protected string $token,
        protected int $timeout = 10,
        protected int $retryAttempts = 3,
        protected int $retryDelayMs = 1000,
    ) {}

    /**
     * Fetch ad data from the MaxConnect API.
     *
     * @return array{campaigns: array, meta?: array}
     * @throws MaxConnectApiException
     */
    public function getAdData(): array
    {
        $lastException = null;

        for ($attempt = 1; $attempt <= $this->retryAttempts; $attempt++) {
            try {
                $response = Http::withToken($this->token)
                    ->timeout($this->timeout)
                    ->retry(0) // We handle retries manually for full control
                    ->acceptJson()
                    ->get("{$this->baseUrl}/ad-data");

                if ($response->successful()) {
                    $data = $response->json();
                    if (empty($data['data']['campaigns'])) {
                        throw MaxConnectApiException::invalidResponse('No campaigns in response');
                    }
                    return $data['data'];
                }

                $status = $response->status();
                $body = $response->body();

                // Don't retry client errors (4xx) - they won't succeed on retry
                if ($status >= 400 && $status < 500) {
                    throw MaxConnectApiException::clientError(
                        $status,
                        $body,
                        $response->json('message', 'Request failed')
                    );
                }

                // 5xx - retry
                $lastException = MaxConnectApiException::serverError(
                    $status,
                    $body,
                    "Attempt {$attempt}/{$this->retryAttempts} failed"
                );
                Log::warning('MaxConnect API server error, retrying', [
                    'attempt' => $attempt,
                    'status' => $status,
                ]);

                if ($attempt < $this->retryAttempts) {
                    usleep($this->retryDelayMs * 1000);
                }
            } catch (RequestException $e) {
                $lastException = MaxConnectApiException::networkError($e->getMessage());
                Log::warning('MaxConnect API network error', [
                    'attempt' => $attempt,
                    'message' => $e->getMessage(),
                ]);

                if ($attempt < $this->retryAttempts) {
                    usleep($this->retryDelayMs * 1000);
                }
            }
        }

        throw $lastException ?? MaxConnectApiException::unknown('Unknown error');
    }

    /**
     * Create from config.
     */
    public static function fromConfig(): self
    {
        $config = config('maxconnect');
        return new self(
            baseUrl: rtrim($config['api_url'], '/'),
            token: $config['api_token'],
            timeout: $config['timeout'] ?? 10,
            retryAttempts: $config['retry']['attempts'] ?? 3,
            retryDelayMs: $config['retry']['delay_ms'] ?? 1000,
        );
    }
}
