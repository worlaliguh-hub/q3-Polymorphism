<?php
declare(strict_types=1);

// Name::Delanyo Worlali Guh
// Student ID: 22438434
// Question 3: Polymorphism (Checkout Payment Methods)

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

echo "--- Network enum ---" . PHP_EOL;
foreach (Network::cases() as $case) {
    echo $case->name . ' = ' . $case->value . PHP_EOL;
}
echo "Network::from('MTN'): " . Network::from('MTN')->name . PHP_EOL;
echo "Network::tryFrom('Vodafone'): " . (Network::tryFrom('Vodafone')?->name ?? 'null') . PHP_EOL;

$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111 1111 1111 1234'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

echo PHP_EOL . "--- Checkout for GHS 200 ---" . PHP_EOL;
$totalFees = 0.0;
foreach ($methods as $method) {
    echo checkout($method, 200.00) . PHP_EOL;
    $totalFees += $method->getFee(200.00);
}
echo PHP_EOL . 'Total of all fees: GHS ' . number_format($totalFees, 2, '.', '') . PHP_EOL;

echo PHP_EOL . "--- Other mobile money networks ---" . PHP_EOL;
echo checkout(new MobileMoney(Network::Telecel, '0201112222'), 50.00) . PHP_EOL;
echo checkout(new MobileMoney(Network::AirtelTigo, '0267778888'), 80.00) . PHP_EOL;

echo PHP_EOL . "--- Invalid input must be rejected ---" . PHP_EOL;
foreach (['12345', '1234567890', '02412345678', '024123456a'] as $badPhone) {
    try {
        new MobileMoney(Network::MTN, $badPhone);
    } catch (InvalidArgumentException $e) {
        echo 'Phone "' . $badPhone . '" rejected: ' . $e->getMessage() . PHP_EOL;
    }
}
try {
    new CardPayment('12');
} catch (InvalidArgumentException $e) {
    echo 'Card "12" rejected: ' . $e->getMessage() . PHP_EOL;
}
try {
    echo checkout(new CashPayment(), 0.0);
} catch (InvalidArgumentException $e) {
    echo 'Amount 0 rejected: ' . $e->getMessage() . PHP_EOL;
}

echo PHP_EOL . "--- A new payment type needs no change to checkout() ---" . PHP_EOL;
$voucher = new class implements PaymentMethod {
    public function getName(): string
    {
        return 'Gift Voucher';
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
};
echo checkout($voucher, 200.00) . PHP_EOL;