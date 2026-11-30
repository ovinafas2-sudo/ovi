<?php

use Booking\Domain\Money;


test("Money::of function work correctly", function () {
    $money = Money::of(150_000);
    assert_same(150_000, $money->amount(), "Price");
    aseert_same("Rial", $money->currency(), "Default currency");
});