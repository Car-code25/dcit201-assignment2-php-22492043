<?php

class CardPayment implements PaymentMethod
{
    private String $cardNumber;
    public function  __construct(string $cardNumber){
        $this->cardNumber = $cardNumber;
    }

    public function getName(): string{
        return substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float{
        return $amount * 0.025;
    }

}