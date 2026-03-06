<?php

namespace App\Models;

use CodeIgniter\Model;

class NewsletterModel extends Model
{
    protected $table = 'newsletter';
    protected $primaryKey = 'id';
    protected $allowedFields = ['email'];
    protected $validationRules = [
        'email' => 'required|valid_email|is_unique[newsletter.email]',
    ];
    protected $validationMessages = [
        'email' => [
            'is_unique' => 'Cet email est déjà inscrit.',
            'valid_email' => 'Veuillez entrer une adresse email valide.'
        ]
    ];
}
