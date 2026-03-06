<?php

namespace App\Libraries\Commands;

class RemoveFromCartCommand implements Command {
    private $basketService;
    private $productId;

    // Accepte 2 arguments uniquement
    public function __construct($basketService, int $productId) {
        $this->basketService = $basketService;
        $this->productId = $productId;
    }

    public function execute(): void {
        // Utilise la méthode remove de ton SessionBasket
        $this->basketService->remove($this->productId);
    }

    public function undo(): void {
        $this->basketService->add($this->productId, 1);
    }
}