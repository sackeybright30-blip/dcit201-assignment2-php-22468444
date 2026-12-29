<?php
// Name: Bright Bortey Sackey | Student ID: 22468444 | Question 2
declare(strict_types=1);

require_once __DIR__ . '/Products.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 25, 'FD-002', '2026-11-15');
$kettle = new ElectronicItem('Electric Kettle', 180, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A15', 2000, 'PH-001', 24, 128);

foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . "\n";
}

$today = '2026-12-28';
foreach ([$rice, $milk] as $food) {
    echo "{$food->getSku()} expired on $today? " . ($food->isExpired($today) ? 'Yes' : 'No') . "\n";
}

$phone->applyDiscount(10);
echo "After 10% off: {$phone->getSummary()}\n";

try {
    $phone->applyDiscount(150);
} catch (InvalidArgumentException $e) {
    echo "Rejected: {$e->getMessage()}\n";
}

echo 'Phone is a Product? ' . ($phone instanceof Product ? 'Yes' : 'No') . "\n";

$class = get_class($phone);
while ($class !== false) {
    echo $class . "\n";
    $class = get_parent_class($class);
}
