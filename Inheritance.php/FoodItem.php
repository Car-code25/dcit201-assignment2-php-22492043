<?php

class FoodItem extends Product
{
    public string $expiryDate;

    public function __construct(string $name, float $price, string $sku,  string $expiryDate){
        parent::__construct($name, $price, $sku);
        $this->expiryDate = $expiryDate;
    }

   public function isExpired(string $today):bool{
       if($this->expiryDate==$today){
           return true;
       }
       else{
           echo "Not expired";
           return false;
       }
   }

   public function getSummary():string{
      return parent::getSummary() . " " . $this->expiryDate;

   }

}