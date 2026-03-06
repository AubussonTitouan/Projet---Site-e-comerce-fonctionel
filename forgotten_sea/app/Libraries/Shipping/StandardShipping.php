<?php
namespace App\Libraries\Shipping;

class StandardShipping implements ShippingStrategy {
    public function calculate(float $orderAmount): float {
        return 5.00; // Tarif fixe de 5€
    }
}