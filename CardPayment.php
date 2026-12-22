<?php
declare(strict_types=1);

// Name::Delanyo Worlali Guh
// Student ID: 22438434
// Question 3: Polymorphism (Checkout Payment Methods)

require_once __DIR__ . '/PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    private const FEE_RATE = 0.025;   // 2.5%

    private string $lastFour;

    public function __construct(string $cardNumber)
    {
        $digits = preg_replace('/[\s-]/', '', $cardNumber);
        if (!preg_match('/^\d{4,}\z/', $digits)) {
            throw new InvalidArgumentException('Card number must contain at least 4 digits and only digits.');
        }
        // Keep only the last 4 digits: the full number is never stored
        $this->lastFour = substr($digits, -4);
    }

    public function getName(): string
    {
        return 'Card (**** ' . $this->lastFour . ')';
    }

    public function getFee(float $amount): float
    {
        return round($amount * self::FEE_RATE, 2);
    }
}