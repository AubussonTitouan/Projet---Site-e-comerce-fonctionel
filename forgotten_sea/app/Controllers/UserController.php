<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\UserModel;

class UserController extends BaseController
{
    public function render()
    {
        return view('pages/user', ['user'=>model('UserModel')->find(auth()->user()->id)]);
    }

}
