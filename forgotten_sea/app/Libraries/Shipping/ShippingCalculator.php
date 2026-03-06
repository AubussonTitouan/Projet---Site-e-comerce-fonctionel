<?php
namespace App\Libraries\Shipping;

class ShippingCalculator {
    private ShippingStrategy $strategy;

    public function __construct(ShippingStrategy $strategy) {
        $this->strategy = $strategy;
    }

    public function calculate(float $amount): float {
        return $this->strategy->calculate($amount);
    }
}