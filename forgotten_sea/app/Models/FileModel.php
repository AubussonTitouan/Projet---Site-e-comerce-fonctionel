<?php

namespace App\Models;

use CodeIgniter\Model;

class FileModel extends Model
{
    protected $table = 'files';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'filename',
        'product_id',
        'created_at'
    ];

    protected $useTimestamps = true;

    public function setImageForProduct(){
        
    }
}
