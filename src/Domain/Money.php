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

    public static function zero():self
    {

        return new self(0 , "Rial");

    }

    public function isZero():bool
    {

          return $this->amount === 0;

    }

    public function add(self $money):self
    {
        $result = $this->amount  +  $money->amount;
        return new self ($result , $this->currency);
        
               
    }

    public function subtract( self $money ):self
    {
         $result = $this->amount - $money->amount;
         return new self($result , $this->currency);
    }

    public function equals(self $money):self
    {
        return  $this->amount === $money->amount   &&  $this->currency === $money->currency ;
                
    }

    public function checkCurrency(self $money):void
    {

         if($this->currency !== $money->currency)
         {
             throw new InvalidArgumentException("متفاوت بودن واحد پولی ") ;

         }
    }
}