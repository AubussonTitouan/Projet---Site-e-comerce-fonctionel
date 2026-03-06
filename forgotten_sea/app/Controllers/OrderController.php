<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class OrderController extends BaseController
{
    public function renderAll()
    {
        return view('pages/orders', ['orders' => model('OrderModel')
                                                ->where('user', auth()->user()->id)
                                                ->where('status', 2)
                                                ->findAll()]);
    }

    public function renderOne($id) {
        return view('pages/order', ['order' => model('OrderModel')->find($id),
                                    'products' => model('OrderModel')->findProductOrder($id)]);
    }
}
