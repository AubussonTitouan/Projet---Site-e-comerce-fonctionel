<?php

use App\Controllers\BasketApiController;
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'HomeController::render');
$routes->get('qui-sommes-nous', 'HomeController::renderAbout');
$routes->get('produits', 'ProductController::renderAll');
$routes->get('produit/(:num)', 'ProductController::renderOne/$1');
$routes->get('compte', 'UserController::render');
$routes->get('commandes', 'OrderController::renderAll');
$routes->get('commande/(:num)', 'OrderController::renderOne/$1');
$routes->get('paiement', 'PaymentController::render');
$routes->get('search', 'ProductController::search');
$routes->get('force-login', function() {
    $auth = auth();
    $userModel = model('UserModel');
    $user = $userModel->find(1); // L'ID de l'admin dans ton SQL est 1
    $auth->login($user);
    return "Vous êtes connecté en tant qu'admin ! <a href='".base_url('payment')."'>Aller au panier</a>";
});
$routes->get('products', 'ProductController::search');
$routes->post('payment/validate', 'PaymentController::validatePayment');
$routes->post('newsletter/subscribe', 'NewsletterController::subscribe');




// Admin panel
$routes->group('admin', ['filter' => 'admin'], function($routes) { // Ces routes ne sont valables que pour les personnes connectés sous un compte admin

    // REQUETES GET ----------------------------------------------------------------------

    // Pages users
    $routes->get('users/user/(:num)', 'AdminController::renderUser/$1');
    $routes->get('users/userModify/(:num)', 'AdminController::renderModifyUser/$1');
    $routes->get('users/page/(:num)', 'AdminController::renderUsersPage/$1'); // Page principale des users

    // Pages catégories
    $routes->get('categories/add', 'AdminController::renderAddACategory');
    $routes->get('categories/delete/(:num)', 'AdminController::renderCategoryDelete/$1');
    $routes->get('categories/category/(:num)', 'AdminController::renderThisCategory/$1');
    $routes->get('categories', 'AdminController::renderAllCategories'); // Page principale des catégories

    // Pages produits
    $routes->get('products/product/(:num)', 'AdminController::renderThisProduct/$1');
    $routes->get('products/modifyProduct/(:num)', 'AdminController::renderProductModify/$1');
    $routes->get('products/add', 'AdminController::renderProductAdd');
    $routes->get('products/page/(:num)', 'AdminController::renderProductsPage/$1'); // Page principale des produits
    
    // Pages orders
    $routes->get('orders/order/(:num)', 'AdminController::renderThisOrder/$1');
    $routes->get('orders', 'AdminController::renderFirstOrders'); // Page principale des produits

    // Menu principal de l'admin panel
    $routes->get('', 'AdminController::render');

    // REQUETES POST ----------------------------------------------------------------------

    // Pages users
    $routes->post('users/userModify/(:num)','AdminController::renderModifyUser/$1');
    $routes->post('users/page/(:num)','AdminController::renderUsersPage/$1');

    // Pages catégories
    $routes->post('categories/delete/(:num)', 'AdminController::renderCategoryDelete/$1');
    $routes->post('categories/add', 'AdminController::renderAddACategory');
    $routes->post('categories/category/(:num)', 'AdminController::renderThisCategory/$1');
    $routes->post('categories', 'AdminController::renderAllCategories');

    // Pages produits
    $routes->post('products/add', 'AdminController::renderProductAdd');
    $routes->post('products/modifyProduct/(:num)', 'AdminController::renderProductModify/$1');
    $routes->post('products/page/(:num)', 'AdminController::renderProductsPage/$1');

    // Pages orders
    $routes->post('orders/order/(:num)', 'AdminController::renderThisOrder/$1');
});





// API
// Basket
$routes->post('api/basket/getBasket', 'BasketApiController::getBasket');
$routes->post('api/basket/addProduct', 'BasketApiController::addproduct');
$routes->post('api/basket/removeProduct', 'BasketApiController::removeProduct');
$routes->post('api/basket/updateProductQty', 'BasketApiController::updateProductQty');
$routes->post('api/basket/saveBasket', 'BasketApiController::saveBasket');

// User
$routes->post('api/user/updateUser', 'UserApiController::updateUser');
$routes->post('api/user/deleteUser', 'UserApiController::deleteUser');




service('auth')->routes($routes);
