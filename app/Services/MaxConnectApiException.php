<?php

namespace App\Services;

use Exception;

class MaxConnectApiException extends Exception
{
    public function __construct(
        string $message,
        protected ?int $statusCode = null,
        protected ?string $responseBody = null,
    ) {
        parent::__construct($message);
    }

    public static function clientError(int $status, string $body, string $message): self
    {
        return new self(
            message: "API client error ({$status}): {$message}",
            statusCode: $status,
            responseBody: $body,
        );
    }

    public static function serverError(int $status, string $body, string $message): self
    {
        return new self(
            message: "API server error ({$status}): {$message}",
            statusCode: $status,
            responseBody: $body,
        );
    }

    public static function networkError(string $message): self
    {
        return new self(message: "Network error: {$message}");
    }

    public static function invalidResponse(string $message): self
    {
        return new self(message: "Invalid API response: {$message}");
    }

    public static function unknown(string $message): self
    {
        return new self(message: $message);
    }

    public function getStatusCode(): ?int
    {
        return $this->statusCode;
    }

    public function getResponseBody(): ?string
    {
        return $this->responseBody;
    }

    public function toArray(): array
    {
        return [
            'message' => $this->getMessage(),
            'status_code' => $this->statusCode,
        ];
    }
}
