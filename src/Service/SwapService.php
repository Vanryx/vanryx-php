<?php

namespace Vanryx\Service;

use Vanryx\VanryxClient;

class SwapService
{
    public function __construct(
        private readonly VanryxClient $client
    ) {
    }

    /**
     * @param string $fromCurrency
     * @param string $toCurrency
     * @return array<string, mixed>
     */
    public function getRate(string $fromCurrency, string $toCurrency): array
    {
        return $this->client->request('POST', '/swap/rate', [
            'from_currency' => $fromCurrency,
            'to_currency' => $toCurrency,
        ]);
    }
}
