<?php
namespace App\Libraries\Observers;

interface OrderObserver {
    public function update(array $products);
}