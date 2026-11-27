<?php

namespace Vanryx\Service;

use Vanryx\VanryxClient;

class PaymentService
{
    public function __construct(
        private readonly VanryxClient $client
    ) {
    }

    /**
     * @param array<string, mixed> $params
     * @return array<string, mixed>
     */
    public function createInvoice(array $params): array
    {
        return $this->client->request('POST', '/payment/invoice', $params);
    }

    /**
     * @param array<string, mixed> $params
     * @return array<string, mixed>
     */
    public function createStaticAddress(array $params): array
    {
        return $this->client->request('POST', '/payment/static-address', $params);
    }
}
