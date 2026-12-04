<?php
    require __DIR__."/vendor/autoload.php";
    use Booking\Domain\Money;
    $m1 = Money::of(1000 , "Rial");
    $m2=  Money::of(1000 , "Usd");

    echo $m1->add($m2)->amount();

    