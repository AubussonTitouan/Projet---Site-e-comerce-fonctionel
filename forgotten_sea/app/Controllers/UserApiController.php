<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\UserModel;

class UserApiController extends BaseController
{
    private $model = null;

    public function __construct(){
        $this->model = new UserModel();
    }

   public function updateUser()
    {
        $user = auth()->user();
        $userInfo = $this->request->getJSON(true);

        if (!$user) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Aucun utilisateur connecté',
            ]);
        }
        if (empty($userInfo)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Aucune donnée transmise',
            ]);
        }
        

        $allowed = ['firstname', 'lastname', 'address', 'city'];
        $cleanData = array_intersect_key($userInfo, array_flip($allowed));

        if (empty($cleanData)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Aucun champ valide à modifier',
            ]);
        }

        $this->model->update($user->id, $cleanData);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Modification réussie',
        ]);
    }

    public function deleteUser()
    {
       
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Pas encore implémenté',
        ]);
    }

}
