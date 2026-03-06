<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\NewsletterModel;

class NewsletterController extends BaseController
{
    public function subscribe()
    {
        $email = $this->request->getPost('email');
        
        $model = new NewsletterModel();

        if ($model->save(['email' => $email])) {
             return redirect()->to(base_url('#footer'))->with('success', 'Bienvenue à bord ! Votre inscription à la newsletter est confirmée.');
        } else {
             return redirect()->to(base_url('#footer'))->withInput()->with('errors', $model->errors());
        }
    }
}
