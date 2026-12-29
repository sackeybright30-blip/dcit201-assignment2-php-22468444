<?php
// Name: Bright Bortey Sackey | Student ID: 22468444 | Question 3
declare(strict_types=1);

require_once __DIR__ . '/Payments.php';

$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111111111111111'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$amount = 200.0;
$totalFees = 0.0;
foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees += $method->getFee($amount);
}
printf("Total fees: GHS %.2f\n", $totalFees);

try {
    new MobileMoney(Network::Telecel, '12345');
} catch (InvalidArgumentException $e) {
    echo "Rejected: {$e->getMessage()}\n";
}
