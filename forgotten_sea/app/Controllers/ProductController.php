<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProductModel;

class ProductController extends BaseController
{
    public function renderAll()
    {
    
        return $this->search(); 
    }

    public function renderOne($id)
    {
        return view('pages/product', ['product' => model(ProductModel::class)->find($id)]);
    }

    public function search()
    {
        $productModel = new ProductModel();

    // On récupère TOUS les paramètres de l'URL
    $keyword    = $this->request->getGet('keyword');
    $category   = $this->request->getGet('category');
    $priceRange = $this->request->getGet('price_range');
    $inStock    = $this->request->getGet('in_stock');
    $sort       = $this->request->getGet('sort'); 

    // ON récupère 18 articles par pages
    $perPage = $this->request->getGet('per_page') ?? 18;

    if ($perPage>48){
        $perPage=48;
    }

    $query = $productModel->getFilteredProducts(
        $keyword, 
        $category, 
        $priceRange, 
        $inStock,
        $sort 
    );

    $products = $query->paginate($perPage);
    $pager = $productModel->pager;

    $data = [
        'products'   => $products,
        'categories' => $productModel->getAllCategories(),
        'keyword'    => $keyword ?? '',
        'pager'      => $pager,
        'perPage'    => $perPage
    ];

    return view('pages/products', $data);
    }
}