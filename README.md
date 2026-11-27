# Vanryx PHP SDK

A clean, modular PHP 8.1+ SDK for the Vanryx API.

## Installation

```bash
composer require vanryx/vanryx-php
```

## Usage

```php
use Vanryx\VanryxClient;

$client = new VanryxClient('your-api-key');

// Create an invoice
$invoice = $client->payment->createInvoice([
    'amount' => '49.95',
    'currency' => 'USD'
]);

// Create a static address
$address = $client->payment->createStaticAddress([
    'to_currency' => 'BTC',
    'network' => 'bitcoin'
]);

// Get swap rate
$rate = $client->swap->getRate('BTC', 'USD');
```

## Webhooks

```php
use Vanryx\WebhookHandler;

$handler = new WebhookHandler();
$payload = json_decode(file_get_contents('php://input'), true);

if ($handler->isInvoiceFulfilled($payload)) {
    $dedupeKey = $handler->eventDedupeKey($payload);
    // Process the payment
}
```
