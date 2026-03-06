<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Libraries\SessionBasket;

class PaymentController extends BaseController
{
    public function render()
    {
        $user = auth()->user();
        if (!$user) return redirect()->to('/login');

        $orderModel = model('OrderModel');
        
       
        $basketId = $orderModel->getBasketId($user->id);
        
        if (!$basketId) {
            return redirect()->to('/')->with('error', 'Panier introuvable.');
        }

        $basket = $orderModel->find($basketId);
        $products = $orderModel->findProductOrder($basketId);

       
        $subtotal = 0;
        foreach ($products as $p) {
            if (intval($p->quantity) > intval($p->stock)) {
                return redirect()->to('/')->with('error', "Le stock de '{$p->name}' a changé. Veuillez ajuster votre panier.");
            }
            $subtotal += $p->price * $p->quantity;
        }

        // --- STRATEGY PATTERN ---
        $method = $this->request->getGet('method') ?? 'standard';
        $strategy = ($method === 'express') 
            ? new \App\Libraries\Shipping\ExpressShipping() 
            : new \App\Libraries\Shipping\StandardShipping();

        $calculator = new \App\Libraries\Shipping\ShippingCalculator($strategy);
        $shippingCost = $calculator->calculate($subtotal);

        return view('pages/payment', [
            'basket'       => $basket, 
            'basketId'     => $basketId,
            'products'     => $products,
            'subtotal'     => $subtotal,
            'shippingCost' => $shippingCost,
            'total'        => $subtotal + $shippingCost,
            'method'       => $method,
            'user'         => $user
        ]);
    }

    public function validatePayment()
{
    $user = auth()->user();
    $orderModel = model('OrderModel');
    $basketId = $this->request->getPost('basket_id');
    
    if (!$basketId) {
        return redirect()->to('/')->with('error', 'Session invalide.');
    }

    
    $products = $orderModel->findProductOrder($basketId);
    $order = $orderModel->find($basketId);

    foreach ($products as $p) {
     
        if (intval($p->quantity) > intval($p->stock)){
            return redirect()->back()->with('error', "Désolé, le produit '{$p->name}' n'est plus disponible en quantité suffisante (Stock : {$p->stock}).");
        }
    }

    $orderSubject = new \App\Libraries\Observers\OrderSubject();
    $orderSubject->attach(new \App\Libraries\Observers\StockObserver());
    $orderSubject->notify($products);
    
 
    $db = \Config\Database::connect();
    $db->query("UPDATE `order` SET `status` = 2 WHERE `id` = ?", [$basketId]);
    SessionBasket::getInstance()->removeBasket($user->id);

   
    return view('pages/success', [
        'order'    => $order,
        'products' => $products,
        'user'     => auth()->user()
    ]);

    
}

   

    

}
