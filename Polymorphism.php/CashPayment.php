<?php

class CashPayment
{

    public function getName():string
    {
        return "Cash";
    }

    public function getFee():float{
        return 0.00;
    }




}