<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class Order extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at', 'deleted_at'];
    protected $casts   = [];
    protected $attributes = ['lines'];


    public function setProducts(array $products){
        $this->attributes['lines'] = $products;
    }

    public function getProducts() : array {
        return $this->attributes['lines'];
    }

}
