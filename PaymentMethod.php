<?php
declare(strict_types=1);

// Name: :Delanyo Worlali Guh
// Student ID: 22438434
// Question 3: Polymorphism (Checkout Payment Methods)

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}