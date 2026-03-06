<?php

namespace App\Libraries\Commands;

class AddToCartCommand implements Command {
    private $basketService;
    private $productId;
    private $qty;

    public function __construct($basketService, int $productId, int $qty) {
        $this->basketService = $basketService;
        $this->productId = $productId;
        $this->qty = $qty;
    }

    public function execute(): void {
        $this->basketService->add($this->productId, $this->qty);
    }

    public function undo(): void {
        $this->basketService->remove($this->productId);
    }
}