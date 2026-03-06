<?php

namespace App\Libraries;

class SessionBasket
{

    private static ?SessionBasket $instance = null;
    private array $basket = [];

    private function __construct()
    {
        $this->basket = session()->get('basket') ?? [];
    }

    static function getInstance(): SessionBasket
    {
        if (self::$instance === null) {
            self::$instance = new SessionBasket();
        }
        return self::$instance;
    }

    public function getBasket(): array
    {

        $mapped = [];
        foreach ($this->basket as $productId => $qty) {
            $mapped[] = [
                'product'  => $productId,
                'quantity' => $qty,
            ];
        }
        return $mapped;

    }

    public function removeBasket() : void
    {
        $this->basket = [];
        $this->updateBasket();
    }

    private function updateBasket() : void
    {
        session()->set('basket', $this->basket);
    }

    /**
     * @param array<int, array{product:int, quantity:int}> $list
     */
    public function addProduct(array $list): void
    {
        foreach ($list as $line) {
            $this->basket[$line['product']] = ($this->basket[$line['product']] ?? 0) + $line['quantity'];
        }
        $this->updateBasket();
    }

    /**
    * @param array<int> $list
    */
    public function removeProduct(array $productIds) : void
    {
        foreach ($productIds as $productId) {
            unset($this->basket[(int) $productId]);
        }
        $this->updateBasket();
    }

    /**
    * @param array<int, array{product:int, quantity:int}> $list
    */
    public function updateProductQty(array $list) : void
    {
        foreach ($list as $line) {
            $this->basket[$line['product']] = $line['quantity'];
        }
        $this->updateBasket();
    }


}
