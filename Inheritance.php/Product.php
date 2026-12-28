<?php

class Product
{
    protected string $name;
    protected float $price;
    private string $sku;

    public function __construct(string $name, float $price, string $sku){
        $this->name = $name;
        $this->price = $price;
        $this->sku = $sku;
    }
    public final function getSku(): string
    {
        return $this->sku;
    }

    public final function getPrice(): string
    {
        return $this->price;
    }

    public  function getSummary(): string
    {
        return $this->name . " " . $this->sku . "-" . $this->price;
    }

    public function addDiscount(float $percent):float{
        return (100-$percent)/100 * $this->price;
    }



}