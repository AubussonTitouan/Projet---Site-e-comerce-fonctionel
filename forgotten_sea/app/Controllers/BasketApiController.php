<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Libraries\SessionBasket;

class BasketApiController extends BaseController
{
   public function getBasket()
    {
        $basketSession = SessionBasket::getInstance();
        $sessionData = $basketSession->getBasket();
        $dbData = [];

        // Recuperation du panier DB si l'utilisateur est connecté
        $user = auth()->user();
        if ($user) {
            $dbData = model('OrderModel')->getBasket($user->id);
        }

        // Si un panier a été trouvé en DB, fusion avec la session
        if (!empty($dbData)) {
            $basketSession->addProduct($dbData);
            model('OrderModel')->removeBasket($user->id);
        }

        // Recuperation de panier session
        $basket = $basketSession->getBasket();

        // Si le panier est toujours vide, on return un message d'erreur
        if (empty($basket)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Aucun panier trouvé sur le navigateur ou dans la base de données',
            ]);
        }

        // Si le panier n'est pas vide, on recupere les details des produits
        $basketProductList = model('ProductModel')->getProductDetails($basket);

        // Si la recuperation des details echoue, on return un message d'erreur
        if (empty($basketProductList)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Échec de récupération des détails des produits du panier',
            ]);
        }

        // Si la recuperation des details s'est bien passé, on selectionne le bon message et on return le panier
        $message = empty($sessionData) ? 'Panier récupéré dans la base de données' : 
        (empty($dbData) ? 'Panier récupéré sur le navigateur' : 'Panier de la base de données fusionné avec celui de la session');

        return $this->response->setJSON([
            'success' => true,
            'message' => $message,
            'data'    => $basketProductList,
        ]);
    }

    public function saveBasket(){
        $user = auth()->user();
        if (!$user) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Utilisateur non connecté, enregistrement du panier impossible'
            ]);
        }
        $basket = SessionBasket::getInstance()->getBasket();
        $success = model('OrderModel')->saveBasket($user->id, $basket);

        $message = $success ? 'Panier bien enregistré dans la base de données' : 'Enregistrement du panier echoué';

        return $this->response->setJSON([
            'success' => $success,
            'message' => $message
        ]);
    }

    public function addProduct(){
        $productId  = $this->request->getPost('productId');
        $productQty = $this->request->getPost('productQty') ?? 1;

        SessionBasket::getInstance()->addProduct([['product' => $productId, 'quantity' => $productQty ?? 1]]);
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Produit ajouté au panier'
        ]);
    }

    public function removeProduct(){

        $productIds = $this->request->getPost('productIds');

        $basketSession = SessionBasket::getInstance();
        $basketSession->removeProduct($productIds);
        $user = auth()->user();
        if ($user) {
            if(empty($basketSession->getBasket())){

                $dbData = model('OrderModel')->removeBasket($user->id);
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Produit supprimé, panier vide et supprimé de la base de données'
                ]);
            }
        }
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Produit supprimé du panier'
        ]);
    }

    public function updateProductQty(){


        $list = $this->request->getPost('basketLines');

        SessionBasket::getInstance()->updateProductQty($list);
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Quantité(s) de produit(s) bien mise(s) à jour dans le panier'
        ]);
    }

}
