<?php

use Booking\Domain\Money;


test("Money::of function work correctly", function () {
    $money = Money::of(150_000);
    assert_same(150_000, $money->amount(), "Price");
    assert_same("Rial", $money->currency(), "Default currency");
});

test("Test for zero amounts", function () {
    assert_throws(fn() => Money::of(-1), InvalidArgumentException::class, 'Invalid under zero amount');
});

test("method that set Money to zero", function() {
    assert_same(0, Money::zero()->amount());
});

test("role that chek if Money is zero", function () {
    assert_same(true, Money::zero()->iszero());
    assert_same(false, Money::of(200)->isZero());
});

test("add some money", function () {
    $money1 = Money::of(200_000);
    $money2 = Money::of(150_000);
    $new_amount = $money1->add($money2)->amount();

    assert_same(350_000, $new_amount, "sum");
    assert_same(500_000, Money::of(300_000)->add(Money::of(200_000))->amount(), "sum");
    assert_same(700, Money::of(700)->add(Money::zero())->amount());
});

test("subtract Money", function() {
    assert_same(50_000, Money::of(150_000)->subtract(Money::of(100_000))->amount());
    assert_same(400, Money::of(400)->subtract(Money::zero())->amount());
});

test("test if subtract result was negative", function () {
    assert_throws(fn() => Money::of(1_000)->subtract(Money::of(2_000)), InvalidArgumentException::class, "negative result");
});

test("get currency as argument of ofMethod", function() {
    assert_same("USD", Money::of(1_000, "USD")->currency());
});

test("test for same curency", function () {
    assert_same(600, Money::of(200, "Rial")->add(Money::of(400, "Rial"))->amount());
});

test("test if currency is not same", function() {
    assert_throws(fn() => Money::of(1_000, "IRR")->add(Money::of(3_000, "USD")), InvalidArgumentException::class, "different currency error");
});

test("compare two moneis", function () {
    assert_same(true, Money::of(1_000)->equals(Money::of(1_000)), "is equal");
    assert_same(false, Money::of(1_000)->equals(Money::of(2_000)), "is not equal");
    assert_same(false, Money::of(1_000)->equals(Money::of(1_000, "USD")), "is not equal");
});

test("test if new Money amount was negative ", function () {
    assert_throws(fn() => (new Money(-200, "Rial")), InvalidArgumentException::class, "negative amount on constructor");
});

test("test for constructor arguments (if currency was null)", function() {
    assert_throws(fn() => (new Money(-200)), InvalidArgumentException::class, "without currency");
});


test("negative amount on (of)method", function () {
    assert_throws(fn() => Money::of(-200), InvalidArgumentException::class, "negative amount without currency");
});