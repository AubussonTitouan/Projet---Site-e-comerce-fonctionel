<?php
namespace App\Libraries\Shipping;

class ExpressShipping implements ShippingStrategy {
    public function calculate(float $orderAmount): float {
        // Gratuit si la commande dépasse 100€, sinon 15€
        return ($orderAmount > 100) ? 0.00 : 15.00;
    }
}