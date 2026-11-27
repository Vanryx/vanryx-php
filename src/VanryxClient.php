<?php

namespace Vanryx;

use Vanryx\Service\PaymentService;
use Vanryx\Service\SwapService;
use Vanryx\Exception\VanryxException;
use Vanryx\Exception\AuthenticationException;
use Vanryx\Exception\ForbiddenException;
use Vanryx\Exception\ValidationException;
use Vanryx\Exception\RateLimitException;
use Vanryx\Exception\ServiceUnavailableException;

class VanryxClient
{
    private const BASE_URL = 'https://api.vanryx.com/api/v1';

    public readonly PaymentService $payment;
    public readonly SwapService $swap;

    public function __construct(
        private readonly string $apiKey
    ) {
        $this->payment = new PaymentService($this);
        $this->swap = new SwapService($this);
    }

    /**
     * @param string $method
     * @param string $path
     * @param array<string, mixed> $data
     * @param array<string, string> $headers
     * @return array<string, mixed>
     * @throws VanryxException
     */
    public function request(string $method, string $path, array $data = [], array $headers = []): array
    {
        $url = self::BASE_URL . $path;
        $ch = curl_init($url);

        $defaultHeaders = [
            'Merchant-API-Key: ' . $this->apiKey,
            'Content-Type: application/json',
            'Accept: application/json',
        ];

        foreach ($headers as $key => $value) {
            $defaultHeaders[] = "$key: $value";
        }

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $defaultHeaders);

        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($response === false) {
            throw new VanryxException("CURL Error: $error");
        }

        if (!is_string($response)) {
            throw new VanryxException("Unexpected response type from CURL");
        }

        $decodedResponse = json_decode($response, true);

        if ($httpCode >= 400) {
            $message = $decodedResponse['message'] ?? 'Unknown error';
            $this->handleErrorResponse($httpCode, $message);
        }

        return $decodedResponse;
    }

    private function handleErrorResponse(int $httpCode, string $message): void
    {
        match ($httpCode) {
            401 => throw new AuthenticationException($message),
            403 => throw new ForbiddenException($message),
            422 => throw new ValidationException($message),
            429 => throw new RateLimitException($message),
            503 => throw new ServiceUnavailableException($message),
            default => throw new VanryxException($message, $httpCode),
        };
    }
}
