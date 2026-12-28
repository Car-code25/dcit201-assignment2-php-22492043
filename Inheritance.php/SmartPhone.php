<?php

class SmartPhone extends ElectronicItem
{
    private String $storageSize;

    public function __construct(string $name, float $price, string $sku, int $warrantyMonths, string $storageSize){
        parent::__construct($name, $price, $sku, $warrantyMonths);
        if(str_ends_with($storageSize, "GB")){
            $this->storageSize = $storageSize;
        }

    }

    public function getSummary(): string
    {
        return parent::getSummary() . "  " . $this->storageSize;
    }

}