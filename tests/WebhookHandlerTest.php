<?php

namespace Vanryx\Tests;

use PHPUnit\Framework\TestCase;
use Vanryx\WebhookHandler;

class WebhookHandlerTest extends TestCase
{
    private WebhookHandler $handler;

    protected function setUp(): void
    {
        $this->handler = new WebhookHandler();
    }

    public function testEventDedupeKey(): void
    {
        $payload = [
            'event' => 'transaction.confirmed',
            'transaction' => [
                'tx_id' => 'abc-123'
            ]
        ];

        $this->assertEquals('transaction.confirmed:abc-123', $this->handler->eventDedupeKey($payload));
    }

    public function testIsInvoiceFulfilled(): void
    {
        $payload = [
            'type' => 'Invoice',
            'fulfilled' => true
        ];

        $this->assertTrue($this->handler->isInvoiceFulfilled($payload));

        $payload['fulfilled'] = false;
        $this->assertFalse($this->handler->isInvoiceFulfilled($payload));
    }
}
