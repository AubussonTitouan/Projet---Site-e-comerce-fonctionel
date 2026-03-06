<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\UserModel;
use App\Models\ProductModel;
use App\Models\OrderModel;

class AdminController extends BaseController
{
    protected $userModel;
    protected $productModel;
    protected $OrderModel;

    public function __construct(){
        $this->userModel = new UserModel();
        $this->productModel = new ProductModel();
        $this->orderModel = new OrderModel();
    }

    public function render()
    {
        return view('pages/admin/admin');
    }

    public function renderUsersPage($numPage)
    {
        
        $search = $this->request->getPost('search');

        if ($search !== null && $search !== '') {
            // Rechercher
            $users = $this->userModel->getUsersPageByResearch($search,$numPage);
            $numberOfPages=$this->userModel->getNumberOfUsersPagesResearch($search);
        } else {
            // Sans recherche
            $users = $this->userModel->getUsersAtPage($numPage);
            $numberOfPages=$this->userModel->getNumberOfUsersPages();
        }
        return view('pages/admin/users/adminUsersPage',["numPage"=>$numPage,"users"=>$users,"numberOfPages"=>$numberOfPages,"search"=>$search]);
    }
    
    public function renderUser(int $userId)
    {
        $user = $this->userModel->getUserById($userId);
        if (isset($user)){
            return view('pages/admin/users/adminUser',["user"=>$user,"userId"=>$userId]);
        } else {
            return view('pages/error',["errorMsg"=>"L'utilisateur n'existe pas","urlBack"=>base_url("admin/users/page/1")]);
        }
        
    }

    public function renderModifyUser(int $userId)
    {
        // Variable potentiellement modifié au cours du script
        $success=null;

        // Vérifier si une requête à été détectée
        if ($this->request->getPost('id') !== null) {
            $id = $this->request->getPost('id');
            $firstname = $this->request->getPost('firstname');
            $lastname = $this->request->getPost('lastname');
            $is_admin = $this->request->getPost('is_admin') ? 1 : 0;

            $this->userModel->modifyUser($id, $firstname, $lastname, $is_admin);

            $success=true;
        }

        // Récupérer l'utilisateur
        $user = $this->userModel->getUserById($userId);
        
        // Vérifier si l'utilisateur existe
        if (isset($user)){
            return view('pages/admin/users/adminUserModify',["user"=>$user,"userId"=>$userId, 'success' => $success]);
        } else {
            // L'utilisateur n'existe pas
            return view('pages/error',["errorMsg"=>"L'utilisateur n'existe pas","urlBack"=>base_url("admin/users/page/1")]);
        }
    }

    // Catégories

    public function renderAllCategories()
    {
        $search=$this->request->getPost('search');
        if (isset($search)) {
            $categories = $this->productModel->searchCategories($search);
        } else {
            $categories = $this->productModel->getAllCategories();
        }
        return view('pages/admin/categories/adminCategories',["categories"=>$categories,"search"=>$search]);
    }

    public function renderThisCategory($categoryId)
    {
        $products = $this->productModel->getAllProductsInCategory($categoryId,1,20);
        $categoryName = $this->productModel->getCategoryNameUsingId($categoryId);
        if ($categoryName!=null){
            $newName=$this->request->getPost('newName');
            if (isset($newName)){
                $this->productModel->modifyCategoryNameFoundById($newName,$categoryId);
                $categoryName = $this->productModel->getCategoryNameUsingId($categoryId);
                //$categoryName=$newName;
                return view('pages/admin/categories/adminCategory',["products"=>$products,"categoryName"=>$categoryName->name,"categoryId"=>$categoryId]);
            }
            return view('pages/admin/categories/adminCategory',["products"=>$products,"categoryName"=>$categoryName->name,"categoryId"=>$categoryId]);
        } else {
            // Renvoyer vers une view erreur
            return view('pages/error',["errorMsg"=>"La catégorie n'existe pas","urlBack"=>base_url("admin/categories")]);
        }
        
    }

    // Cette fonction permet d'afficher tout ce qui gère l'ajout d'une catégorie
    function renderAddACategory(){

        $categoryName=$this->request->getPost('name'); // Regarder si il s'agît d'une validation et non pas de l'affichage de la fenêtre de validation

        if (isset($categoryName) && !empty($categoryName)){ // Détecter si c'est une requête d'ajout et non pas une demande d'accès à l'interface pour ajouter
            
            if (strlen($categoryName)>0) {
                // Executer et lire le potentiel code d'erreur ainsi que son message
                $error = $this->productModel->addCategory($categoryName);

                if ($error["code"]==1062){ // Ce code d'erreur signifie qu'on essaye de crée une catégorie alors qu'il existe déjà une catégorie avec ce nom là
                    // Ici on ne fais que traduire en français le message pour que l'utilisateur puisse le comprendre plus
                    return view('pages/admin/categories/adminCategoryAdd',["error"=>"Une catégorie possède déjà ce nom","errorCode"=>$error["code"]]);
                } else {
                    return view('pages/admin/categories/adminCategoryAdd',["error"=>$error["msg"],"errorCode"=>$error["code"]]);
                }
                
            } else {

                // Si le nom est trop petit, pas besoin de s'embêter à essayer, on sait qu'on ne veut pas que ça arrive donc autant dire tout de suite non à l'utilisateur sans passer par la base de données
                return view('pages/admin/categories/adminCategoryAdd',["error"=>"Veuillez compléter le champ 'nom'",'errorCode'=>0]);
            }

        }


        return view('pages/admin/categories/adminCategoryAdd');
    }

    function renderCategoryDelete($categoryId){
        $categoryObj = $this->productModel->getCategoryNameUsingId($categoryId);
        $deletePost=$this->request->getPost('delete');
        // Si on a déjà accepté de supprimer définitivement, on reçoit des données dans post
        if (isset($deletePost)){
            $error = $this->productModel->deleteCategory($categoryId);
            return view('pages/admin/categories/adminCategoryDelete',["categoryObj"=>$categoryObj,"error"=>$error]);
        }
        
        // Si aucune donnée post n'a été reçue, 


        if (isset($categoryObj)) {
            // Afficher la fenêtre de validation de suppresion
             return view('pages/admin/categories/adminCategoryDelete',["categoryObj"=>$categoryObj]);
        } else {
            // La catégorie a déjà été supprimer ou alors le lien n'est pas bon
            return view('pages/error',["errorMsg"=>"Cette catégorie n'existe pas ou a déjà été supprimée","urlBack"=>base_url("admin/categories")]);
        }
           
           
    }

    function renderProductsPage($numPage)
    {
        // Regarder si une recherche a été faite
        $search = $this->request->getGet('search');

        if ($search !== null && $search !== '') {
            // Rechercher
            $products = $this->productModel->getProductsPageByResearch($search,$numPage);
            $numberOfPages=$this->productModel->getNumberOfProductsPagesResearch($search);
        } else {
            // Sans recherche
            $products = $this->productModel->getProductsAtPage($numPage);
            $numberOfPages=$this->productModel->getNumberOfProductsPages();
        }
        return view('pages/admin/products/adminProductsPage',["numPage"=>$numPage,"products"=>$products,"numberOfPages"=>$numberOfPages,"search"=>$search]);
    }

    function renderThisProduct($productId)
    {
        // Rechercher ce produit
        $productObj = $this->productModel->getProductInfos($productId);

        if ($productObj !== null) {
            // Le produit a été trouvé

            // Rechercher la catégorie
            $category = $this->productModel->getCategoryById($productObj->category);
            
            if (isset($category)){
                // La catégorie de ce produit a été trouvé
                return view('pages/admin/products/adminProduct',["productObj"=>$productObj,"productId"=>$productId,"categoryName"=>$category->name]);
            } else {
                // Envoyer une erreur catégorie inexistante
                return view('pages/error',["errorMsg"=>"Une erreur de catégorie inexistante est survenue","urlBack"=>base_url("admin/products/page/1")]);
            }            
        } else {
            // Envoyer une erreur produit inexistant
            return view('pages/error',["errorMsg"=>"Ce produit n'existe pas","urlBack"=>base_url("admin/products/page/1")]);
        }
    }

    function renderProductModify($productId)
    {
        // Rechercher ce produit
        $productObj = $this->productModel->getProductInfos($productId);

        if ($productObj !== null) {
            // Afficher le client

            // Vérifier si une requête a été obtenue
            $newName=$this->request->getPost('name');
            if (isset($newName)){
                // Modifier la table

                // Récupérer les nouveaux paramètres
                $newPrice=$this->request->getPost('price');
                $newCategoryId=$this->request->getPost('category');
                $newStockValue=$this->request->getPost('stock');
                $newImageFile=$this->request->getFile('image');
                $newDescription=$this->request->getPost('description');

                $res = $this->productModel->modifyProduct($productId,$newName,$newPrice,$newCategoryId,$newStockValue,$newImageFile,$newDescription);
                $productObj = $this->productModel->getProductInfos($productId);
            }

            // Rechercher la catégorie
            $category = $this->productModel->getCategoryById($productObj->category);

            // Récupérer toutes les catégories
            $categories = $this->productModel->getAllCategories();
            
            return view('pages/admin/products/adminProductModify',["productObj"=>$productObj,"productId"=>$productId,"categoryName"=>$category->name,"categories"=>$categories]);
        } else {
            // Envoyer une erreur produit inexistant
            return view('pages/error',["errorMsg"=>"Ce produit n'existe pas","urlBack"=>base_url("admin/products/page/1")]);
        }
    }

    function renderProductAdd(){

        // Récupérer toutes les catégories
        $categories = $this->productModel->getAllCategories();

        // Vérifier si une requête a été obtenue
        $newName = $this->request->getPost('name');
        if (isset($newName)) {
            
            // Récupérer les nouveaux paramètres
            $newPrice=$this->request->getPost('price');
            $newCategoryId=$this->request->getPost('category');
            $newStockValue=$this->request->getPost('stock');
            $newImageFile=$this->request->getFile('image');
            $newDescription=$this->request->getPost('description');

            $error = $this->productModel->addProduct($newName,$newPrice,$newCategoryId,$newStockValue,$newImageFile,$newDescription);

            return view('pages/admin/products/adminProductAdd',['error'=>$error["msg"],'errorCode'=>$error["code"],'categories'=>$categories]);
        } else {
            return view('pages/admin/products/adminProductAdd',['categories'=>$categories]);
        }
    }

    // Orders
    public function renderFirstOrders(){
        $ordersToMakeAndSend = $this->orderModel->getFirstsOrdersToMake(10);
        return view('pages/admin/orders/adminOrders',['ordersToMakeAndSend'=>$ordersToMakeAndSend]);
    }

    public function renderThisOrder($orderId){
        
        $error = null;
        $sent = $this->request->getPost('sent');

        $order = $this->orderModel->getThisOrderStatus($orderId);
        
        if (isset($order) && $order->status > 1){
            if (isset($sent)){
                // demande pour mettre la commande en mode "envoyée"

                // Changer le status de la commande
                $this->orderModel->changeOrderStatusToSent($orderId);
                $order = $this->orderModel->getThisOrderStatus($orderId);

                if (!isset($order)) {
                    // Envoyer une erreur commande inexistante
                    return view('pages/error',["errorMsg"=>"La commande a été supprimée pendant cette modification","urlBack"=>base_url("admin/orders")]);
                } elseif(!isset($order->status) || $order->status!=3) {
                    $error="La modification a échouée";
                } else {
                    $error=""; // Dire qu'il n'y a pas eu d'erreur
                }
                
            }
            $productsInOrder = $this->orderModel->getThisOrder($orderId);
            return view('pages/admin/orders/adminThisOrder',['productsInOrder'=>$productsInOrder,"errorCode"=>1,'orderId'=>$orderId,'order'=>$order,'error'=>$error]);
        } else {
            // Envoyer une erreur commande inexistante
            return view('pages/error',["errorMsg"=>$error,"errorCode"=>1,"urlBack"=>base_url("admin/orders")]);
        }

    }
}