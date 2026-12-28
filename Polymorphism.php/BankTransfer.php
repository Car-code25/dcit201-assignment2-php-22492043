<?php

class BankTransfer implements PaymentMethod
{
    private string $bankName;
    public function  __construct(String $bankName){
        $this->bankName = $bankName;
    }

    public function getName(): String {
        return $this->bankName;
    }

    public function getFee(float $amount): float{
        return $amount * 3.50;
    }

}