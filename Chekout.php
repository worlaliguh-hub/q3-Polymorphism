<?php
declare(strict_types=1);

// Name: :Delanyo Worlali Guh
// Student ID: 22438434
// Question 3: Polymorphism (Checkout Payment Methods)

require_once __DIR__ . '/PaymentMethod.php';

// Works with ANY PaymentMethod. It only calls the interface methods and never
// asks which class it has been given (no if, switch or instanceof on the type).
function checkout(PaymentMethod $method, float $amount): string
{
    $amount > 0 or throw new InvalidArgumentException('Amount must be greater than 0.');

    $fee = $method->getFee($amount);

    return sprintf(
        'Amount: GHS %s | Method: %s | Fee: GHS %s | Total: GHS %s',
        number_format($amount, 2, '.', ''),
        $method->getName(),
        number_format($fee, 2, '.', ''),
        number_format($amount + $fee, 2, '.', '')
    );
}