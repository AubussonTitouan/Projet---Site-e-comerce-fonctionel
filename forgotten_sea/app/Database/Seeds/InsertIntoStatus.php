<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InsertIntoStatus extends Seeder
{
    public function run()
    {
        $data = [
            'name' => "pending"
        ];
        $this->db->table('status')->insert($data);

        $data = [
            'name' => "preparation"
        ];
        $this->db->table('status')->insert($data);

        $data = [
            'name' => "sent"
        ];
        $this->db->table('status')->insert($data);
    }
}
