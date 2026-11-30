<?php

namespace Booking\Domain;


class Money
{
    private readonly int $amount; // Price
    private readonly string $currency; // Currency - Rial, Toman, Dollar
    public static function of(int $amount)
    {

    }

    public function amount()
    {
        return 150_000;
    }

    public function currency()
    {
        return "Rial";
    }
}