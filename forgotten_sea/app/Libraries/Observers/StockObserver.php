<?php
namespace App\Libraries\Observers;

class StockObserver implements OrderObserver {
    public function update(array $products) {
        $db = \Config\Database::connect();
        
        foreach ($products as $p) {
            // On récupère le produit actuel
            // Attention : vérifie si c'est p->id ou p->product dans ton objet !
            $id = $p->id ?? $p->product; 
            
            $product = $db->table('product')->where('id', $id)->get()->getRow();
            
            if ($product) {
             
                $newQty = $product->stock - $p->quantity;
               
                $db->table('product')
                   ->where('id', $id)
                   ->update(['stock' => $newQty]); 
            }
        }
    }
}