<?php

function checkout(PaymentMethod $method, float $amount): string
{
    $name = $method->getName();
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return "Amount: GHS " . $amount .
        "\nPayment Method: " . $name .
        "\nFee: GHS " . $fee .
        "\nTotal: GHS " . $total;
}
