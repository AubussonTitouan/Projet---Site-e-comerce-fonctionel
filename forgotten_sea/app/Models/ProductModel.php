<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Entities\Product;



class ProductModel extends Model
{
    protected $table            = 'product';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = Product::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['id', 'name', 'price', 'category', 'stock', 'image', 'description'];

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

    public function getGreatest2s(bool $greatest = true, int $nb = 0)
    {
        $builder = $this->db->table('product p');
        $builder->select('p.*')
            ->join(
                '(SELECT po.product, SUM(po.quantity) AS total_sold
              FROM product_order po
              GROUP BY po.product
              ORDER BY total_sold DESC
              LIMIT ' . $nb . ') top_products',
                'p.id = top_products.product',
                'inner'
            );

        $query = $builder->get();
        $results = $query->getResult($this->returnType);


        return $results;
    }

public function getGreatests(bool $greatest = true, int $nb = 0)
{
    $direction = $greatest ? 'DESC' : 'ASC';

    $builder = $this->db->table('product p');

    $builder->select('p.*, COALESCE(SUM(po.quantity), 0) AS total_sold')
        ->join('product_order po', 'po.product = p.id', 'left')
        ->join('`order` o', 'o.id = po.order AND o.status = 2', 'left')
        ->groupBy('p.id')
        ->orderBy('total_sold', $direction);

    if ($nb > 0) {
        $builder->limit($nb);
    }

    $query = $builder->get();
    return $query->getResult($this->returnType);
}




    // Categories
    public function getAllCategories(){
        return $this->db->table('category')
            ->select('name, id')
            ->get()
            ->getResult();
    }

    public function getAllProductsInCategory($categoryId,$numPage,$pageSize=20){ 
        $offset = ($numPage - 1) * $pageSize;
        return $this->db->table('product')
            ->select('id,name,image')
            ->where('category',$categoryId)
            ->limit($pageSize,$offset)
            ->get()
            ->getResult($this->returnType);
    }

    public function getCategoryNameUsingId($categoryId){
        return $this->db->table('category')
            ->select('name, id')
            ->where('id',$categoryId)
            ->get()
            ->getRow(0);
    }

    public function addCategory($categoryName){
        $builder = $this->db->table('category');

        try {
            $builder->insert(['name' => $categoryName]);
            return ["msg"=>"","code"=>0];
        } catch (\Exception $e) {
            $error=$this->db->error();
            if (isset($error)) {
                return ["msg"=>$e->getMessage(),"code"=>$error["code"]];
            } else {
                return ["msg"=>"Une erreur inconnue est survenue","code"=>1];
            }
        }
    }

    public function deleteCategory($categoryId){
        $builder = $this->db->table('category');

        try {
            $builder->where("id",$categoryId)->delete();
            return "";
        } catch (\Exception $e) {
            return $e->getMessage(); 
        }
    }


    public function modifyCategoryNameFoundById($newCategoryName,$categoryId){ // Function used by adminPanel for Categories and not for products
        return $this->db->table('category')
            ->where('id',$categoryId)
            ->update(['name'=>$newCategoryName]);
    }

    public function getProductDetails($basket){
        $products = [];

        foreach($basket as $basketLine){
            $products[] = ['product' => $this->find($basketLine['product']), 'quantity' => $basketLine['quantity']];
        }

        return $products;
    }
    
    public function getFilteredProducts($keyword, $category, $priceRange, $inStock, $sort)
    {
        // Pour le tri par pertinence (nombre d'achats), on utilise une sous-requête
        if ($sort === 'relevance' || empty($sort)) {
            // Sous-requête pour calculer le total vendu par produit
            $salesSubquery = "(SELECT COALESCE(SUM(po.quantity), 0) 
                              FROM product_order po 
                              JOIN `order` o ON o.id = po.order AND o.status = 2 
                              WHERE po.product = product.id)";
            
            $builder = $this->select("*, $salesSubquery as total_sold", false)
                            ->orderBy('total_sold', 'DESC');

            // Appliquer les filtres
            if (!empty($keyword)) {
                $builder->groupStart()
                    ->like('name', $keyword)
                    ->orLike('description', $keyword)
                    ->groupEnd();
            }

            if (!empty($category)) {
                $builder->where('category', $category);
            }

            if ($inStock === '1') {
                $builder->where('stock >', 0);
            }

            if (!empty($priceRange)) {
                if ($priceRange === '0-50') {
                    $builder->where('price <=', 50);
                } elseif ($priceRange === '50-150') {
                    $builder->where('price >', 50)->where('price <=', 150);
                } elseif ($priceRange === '150+') {
                    $builder->where('price >', 150);
                }
            }

            return $builder;
        }

        // Pour les autres tris, on garde la logique originale
        $builder = $this; 

        if (!empty($keyword)) {
            $builder = $builder->groupStart()
                            ->like('name', $keyword)
                            ->orLike('description', $keyword)
                            ->groupEnd();
        }

        if (!empty($category)) {
            $builder = $builder->where('category', $category);
        }

        if ($inStock === '1') {
            $builder = $builder->where('stock >', 0);
        }

        if (!empty($priceRange)) {
            if ($priceRange === '0-50') {
                $builder = $builder->where('price <=', 50);
            } elseif ($priceRange === '50-150') {
                $builder = $builder->where('price >', 50)->where('price <=', 150);
            } elseif ($priceRange === '150+') {
                $builder = $builder->where('price >', 150);
            }
        }

        switch ($sort) {
            case 'price_asc':
                $builder->orderBy('price', 'ASC');
                break;
            case 'price_desc':
                $builder->orderBy('price', 'DESC');
                break;
            case 'newest':
                $builder->orderBy('id', 'DESC'); 
                break;
        }

        return $builder;
    }

    public function getCategoryById($categoryId)
    {

        return $this->db->table('category')
            ->select('id, name')
            ->where('id',$categoryId)
            ->get()
            ->getRow(0);
    }

    function searchCategories($search){
        return $this->db->table('category')
            ->select('id, name')
            ->like('name', $search)
            ->get()
            ->getResult();
    }

    // Products in admin panel
    public function getProductsAtPage($numPage, $pageSize=20)
    {
        $offset = ($numPage - 1) * $pageSize;

        return $this->db->table('product')
            ->select('id, name, price, category, stock, image, description')
            ->limit($pageSize, $offset)
            ->get()
            ->getResult($this->returnType);
    }

    public function getNumberOfProductsPages($pageSize=20)
    {
        $productsCount = $this->db->table('product')->countAll();
        return (int) ceil(  $productsCount / $pageSize);
    }

    public function getProductsPageByResearch(string $text,$numPage,$pageSize=20)
    {
        $offset = ($numPage - 1) * $pageSize;

        return $this->db->table('product')
            ->select('id, name, price, category, stock, image, description')
            ->groupStart()
                ->like('name', $text)
                ->orLike('description', $text)
                ->orLike('price', $text)
            ->groupEnd()
            ->limit($pageSize, $offset)
            ->get()
            ->getResult($this->returnType);
    }

    public function getNumberOfProductsPagesResearch(string $text,$pageSize=20)
    {
        $productsCount = $this->db->table('product')
            ->groupStart()
                ->like('name', $text)
                ->orLike('description', $text)
                ->orLike('price', $text)
            ->groupEnd()
            ->countAllResults();

        return (int) ceil(  $productsCount / $pageSize);
    }

    public function getProductInfos($productId)
    {
        return $this->db->table('product')
            ->select('id, name, price, category, stock, image, description')
            ->where('id', $productId)
            ->get()
            ->getRow(0, $this->returnType);
    }

    public function modifyProduct($productId,$newName,$newPrice,$newCategoryId,$newStockValue,$newImageFile,$newDescription)
    {
        if (!isset($productId) || !isset($newName) || !isset($newPrice) || !isset($newCategoryId) || !isset($newStockValue) || !isset($newDescription)) return false;
                
        $builder = $this->db->table('product');

        // Récupérer l'image actuelle
        $product = $builder->select('image')->where('id', $productId)->get()->getRowArray();
        $currentImage = $product['image'] ?? null;

        $data = [
            'name' => $newName,
            'price' => $newPrice,
            'category' => $newCategoryId,
            'stock' => $newStockValue,
            'description' => $newDescription
        ];

        if ($newImageFile && $newImageFile->isValid() && !$newImageFile->hasMoved() && $currentImage) {

            $path = FCPATH . 'img/' . $currentImage;

            // Supprimer l'ancienne image si elle existait (normalement oui)
            if (file_exists($path)) {
                unlink($path);
            }

            // Déplacer le nouveau fichier avec le même nom que l'actuel
            try {
                $newImageFile->move(FCPATH . 'img', $currentImage);
            } catch (\Exception $e) {
                // Si l'upload échoue, ne rien changer
                return false;
            }

            // Pas besoin de changer image dans la base de donnée puisque le nom reste le même
        }

        try {
            $builder->where('id', $productId)->update($data);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    public function addProduct($name, $price, $categoryId, $stock, $imageFile, $description)
    {
        // Vérification des champs obligatoires
        if (!isset($name) || !isset($price) || !isset($categoryId) || !isset($stock)) {
            return ["msg" => "Une erreur inconnue est survenue sur des champs non renseignés lors de la requête.", "code" => 2];
        }

        // Vérification que ces champs ne sont pas vides
        if (empty($name)){
            return ["msg" => "Le champs nom doit être remplit", "code" => 3];
        }
        if (empty($price)){
            return ["msg" => "Le champs prix doit être remplit", "code" => 4];
        }
        if (empty($stock)){
            return ["msg" => "Le champs stock doit être remplit", "code" => 5];
        }

        $builder = $this->db->table('product');

        $data = [
            'name' => $name,
            'price' => $price,
            'category' => $categoryId,
            'stock' => $stock,
            'description' => $description ?? ''
        ];

        $imageHasChanged = false;
        // Gestion en premier lieu de l'image si un fichier est fourni
        if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
            $newFileName = uniqid() . '.' . $imageFile->getExtension(); // Nom unique pour éviter les conflits
            try {
                $imageFile->move(FCPATH . 'img', $newFileName); // Faire apparaître le fichier dans le répertoire
                $data['image'] = $newFileName; // Pour enregistrer le nom du fichier dans la base de données
                $imageHasChanged = true;
            } catch (\Exception $e) {
                return ["msg" => "Erreur lors de l'upload de l'image : " . $e->getMessage(), "code" => 6];
            }
        }
        
        // Ajout du produit
        try {
            $builder->insert($data);
            return ["msg" => "Produit ajouté avec succès", "code" => 0];
        } catch (\Exception $e) {
            $error=$this->db->error();
            if (isset($error)) {
                return ["msg"=>$e->getMessage(),"code"=>$error["code"]];
            } else {
                if ($imageHasChanged){
                    // Supprimer l'image
                    $filePath = FCPATH . 'img/' . $newFileName;
                    if (file_exists($filePath)) {
                        unlink($filePath);
                    }
                }
                return ["msg"=>"Une erreur inconnue est survenue","code"=>1];
            }
        }
    }
}