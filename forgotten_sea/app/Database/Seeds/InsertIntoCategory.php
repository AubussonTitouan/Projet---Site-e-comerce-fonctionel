<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InsertIntoCategory extends Seeder
{
    public function run()
    {
        $data = [
            [
            'id'   => 1,
            'name' => 'Joyaux du Récif', 
        ],
        [
            'id'   => 2,
            'name' => 'Maîtres du Camouflage', 
        ],
        [
            'id'   => 3,
            'name' => 'Géants des Océans', 
        ],
        [
            'id'   => 4,
            'name' => 'Prédateurs de Sang-Froid', 
        ],
        [
            'id'   => 5,
            'name' => 'Mystères des Abysses', 
        ],
        [
            'id'   => 6,
            'name' => 'Invertébrés & Crustacés', 
        ],
        [
            'id'   => 7,
            'name' => 'Mammifères Marins', 
        ],
        [
            'id'   => 8,
            'name' => 'Architectes & Nettoyeurs', 
        ],
        [
            'id'   => 9,
            'name' => 'Créatures Toxiques', 
        ],
        [
            'id'   => 10,
            'name' => 'Reptiles & Curiosités', 
        ],
        [
            'id'   => 11,
            'name' => 'Netoyer nos océans',  
        ],
    ];
        $this->db->table('category')->insertBatch($data);
    }
}
