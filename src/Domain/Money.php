<?php

namespace Booking\Domain;


class Money
{
    private readonly int $amount; // Price
    private readonly string $currency; // Currency - Rial, Toman, Dollar

    public function __construct(int $amount , string $currency){

          if($amount <0 ){

               throw new \InvalidArgumentException ("Amount can not negative");
          }

          $this->amount = $amount;
          $this->currency = $currency;

    }

    public static function of(int $amount):self
    {
             return new self ($amount , "Rial");
    }

    public function amount():int
    {
        return  $this->amount;
    }

    public function currency():string
    {
        return $this->currency;
    }
}