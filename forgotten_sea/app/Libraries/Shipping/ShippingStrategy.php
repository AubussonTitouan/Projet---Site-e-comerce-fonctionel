<?php
namespace App\Libraries\Shipping;

interface ShippingStrategy {
    public function calculate(float $orderAmount): float;
}