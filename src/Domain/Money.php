<?php

namespace Booking\Domain;


class Money
{    
    public function __construct(
        private readonly int $amount,
        private readonly string $currency
    ){
        if($amount <0 ){
            throw new \InvalidArgumentException ("Amount can not negative");
        }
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

    public static function zero()
    {

    }

    public function add()
    {

    }

    public function subtract()
    {

    }

    public function equals()
    {
        
    }
}