<?php

namespace Booking\Domain;
use InvalidArgumentException;


class Money
{    
    public function __construct(
        private readonly int $amount,
        private readonly string $currency = "Rial"
    ){
        if($amount <0 ){
            throw new InvalidArgumentException ("Amount can not be negative");
        }
    }

    public static function of(int $amount , string $currency = "Rial"):self
    {
        return new self ($amount , $currency);
    }

    public function amount():int
    {
        return  $this->amount;
    }

    public function currency():string
    {
        return $this->currency;
    }

    public static function zero(string $currency = "Rial"):self
    {

        return new self(0 , $currency);

    }

    public function isZero():bool
    {

        return $this->amount === 0;

    }

    public function add(self $money):self
    {   
        $this->checkCurrency($money);
        $result = $this->amount  +  $money->amount;
        return new self ($result , $this->currency);
        
    }

    public function subtract( self $money ):self
    {
        $this->checkCurrency($money);
        $result = $this->amount - $money->amount;
        return new self($result , $this->currency);
    }

    public function equals(self $money):bool
    {
        return  $this->amount === $money->amount   &&  $this->currency === $money->currency ;
    }

    public function checkCurrency(self $money):void
    {

        if($this->currency !== $money->currency)
        {
            throw new  InvalidArgumentException("متفاوت بودن واحد پولی ") ;
        }
    }
}


$money = new Money(100); // object self()
$money->amount(); // 
$a = Money::of(200); // object  $this->
$a->amount();