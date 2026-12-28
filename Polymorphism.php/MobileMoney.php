<?php

class MobileMoney implements PaymentMethod
{
    private Network $network;
    private string $phone;

    public function __construct(Network $network, string $phone){
        if(!str_starts_with($phone,"0") ||  strlen($phone)!==10){
        throw new InvalidArgumentException("Invalid phone number");
        }

        $this->network = $network;
        $this->phone = $phone;


}

    public function getFee(float $amount): float{
        return $amount * 0.01;
    }

    public function getName(): string
    {
        return $this->network->value;
    }


}