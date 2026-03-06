<?php
namespace App\Libraries\Observers;

class OrderSubject {
    private array $observers = [];

    // Ajouter un observateur (S'abonner)
    public function attach(OrderObserver $observer) {
        $this->observers[] = $observer;
    }

    // Notifier tout le monde
    public function notify(array $products) {
        foreach ($this->observers as $observer) {
            $observer->update($products);
        }
    }
}