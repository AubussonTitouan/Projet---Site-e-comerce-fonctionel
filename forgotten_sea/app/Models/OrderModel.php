<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Entities\Order;

class OrderModel extends Model
{
  protected $table            = '`order`';
  protected $primaryKey       = 'id';
  protected $useAutoIncrement = true;
  protected $returnType       = Order::class;
  protected $useSoftDeletes   = false;
  protected $protectFields    = true;
  protected $allowedFields = ['id', 'user', 'date', 'amount', 'status']; 

  protected bool $allowEmptyInserts = false;
  protected bool $updateOnlyChanged = true;

  protected array $casts = [];
  protected array $castHandlers = [];

  // Dates
  protected $useTimestamps = false;
  protected $dateFormat    = 'datetime';
  protected $createdField  = 'created_at';
  protected $updatedField  = 'updated_at';
  protected $deletedField  = 'deleted_at';

  // Validation
  protected $validationRules      = [];
  protected $validationMessages   = [];
  protected $skipValidation       = false;
  protected $cleanValidationRules = true;

  // Callbacks
  protected $allowCallbacks = true;
  protected $beforeInsert   = [];
  protected $afterInsert    = [];
  protected $beforeUpdate   = [];
  protected $afterUpdate    = [];
  protected $beforeFind     = [];
  protected $afterFind      = [];
  protected $beforeDelete   = [];
  protected $afterDelete    = [];

  public function findProductOrder($orderId, $short = false)
  {
    $select = 'p.id, p.name, p.price, p.category, p.stock, p.image, p.description, po.quantity';
    if ($short) {
      $select = 'p.id as product, po.quantity';
    }
    return $this->db->table('product_order AS po')
      ->select($select)
      ->join('product AS p', 'p.id = po.product')
      ->where('po.`order`', $orderId)
      ->get()
      ->getResult();
  }

  public function getBasketId($userId)
  {
    return $this->db->table('`order`')
      ->select('id')
      ->where('user', $userId)
      ->where('status', 1)
      ->get()
      ->getRow('id');
  }

  public function getBasket($userId)
  {
    $basketId = $this->getBasketId($userId);

    if(!$basketId){
      return [];
    }

    return $this->db->table('product_order AS po')
              ->select('`product`, quantity')
              ->where('`order`', $basketId)
              ->get()
              ->getResultArray();
  }

  public function saveBasket($userId, $basket){
    $basketId = $this->getBasketId($userId);

    if(!$basketId){
      $basketId = $this->createBasket($userId);
    }else{
      $this->db->table('product_order')
         ->where('`order`', $basketId)
         ->delete();
    }

    $dbBasket = [];

    foreach($basket as $key => $line){
      $dbBasket[] = ['order' => $basketId, 'product' => $line['product'], 'quantity' => $line['quantity']];
    }

   
    $success = $this->db->table('product_order')
              ->insertBatch($dbBasket);

    
    if($success){
      $amount = $this->calcTotalAmount($basketId, $basket);
      $success = $this->db->table('order')
                ->where('id', $basketId)
                ->update(['amount' => $amount]);
    }


    return $success;

  }

  private function calcTotalAmount($basketId, $basket){
    $amount = 0;

    $basketProducts = $this->findProductOrder($basketId);

    $prices = [];
    foreach ($basketProducts as $product) {
        $prices[$product->id] = $product->price;
    }
    
    foreach($basket as $line){
      $productId = $line['product'];
      $productQty = $line['quantity'];

      if (isset($prices[$productId])) {
          $amount += $prices[$productId] * $productQty;
      }
    }
    
    return $amount;
  }

  private function createBasket($userId)
  {
    $this->db->table('`order`')
      ->insert([
        'user' => $userId,
        'date' => date('Y-m-d  H:i:s'),
        'status' => 1,
      ]);
    
      return $this->db->insertID();
  }

  public function removeBasket($userId) : bool 
  {

    $basketId = $this->getBasketId($userId);
    if(!$basketId) return false;
    $success = $this->db->table('product_order')->where('`order`', $basketId)->delete();
    $success = $this->db->table('`order`')->where('user', $userId)->where('id', $basketId)->delete();

    return $success;
  }

  public function getFirstsOrdersToMake(int $numberOfShownOrder = 10)
  {
      return $this->db->table('`order` o')
          ->join('`user` u', 'u.id = o.user')
          ->select('o.id, u.firstname, o.date, o.amount, o.status')
          ->where('o.status', 2)
          ->orderBy('o.date', 'ASC') // les plus anciennes en premier
          ->limit($numberOfShownOrder)
          ->get()
          ->getResult();
  }

  public function getThisOrder(int $orderId)
  {
    return $this->db->table('product_order po')
        ->select('po.quantity, p.`id` product_id, p.name, p.image')
        ->join('product p', 'p.`id` = po.product')
        ->where('`order`', $orderId)
        ->get()
        ->getResult();
  }

  public function changeOrderStatusToSent(int $orderId)
  {
    // Cette fonction prends l'order à l'id $orderId puis modifie son status pour le voir comme "envoyé"
    return $this->db->table('`order`')
        ->where('id', $orderId)
        ->update(['status'=>3]);
  }

  public function getThisOrderStatus(int $orderId)
  {
    // Cette fonction prends l'order à l'id $orderId puis modifie son status pour le voir comme "envoyé"
    return $this->db->table('`order`')
        ->select('status')
        ->where('id', $orderId)
        ->get()
        ->getRow(0);
  }

}
