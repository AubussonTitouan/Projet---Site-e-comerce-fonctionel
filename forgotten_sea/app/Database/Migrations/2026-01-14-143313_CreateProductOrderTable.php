<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProductOrderTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            '`order`' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
            ],
            'product' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
            ],
            'quantity' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
            ],
        ]);

        $this->forge->addKey(['`order`', 'product'], true); 
        $this->forge->createTable('product_order');
    }

    public function down()
    {
        $this->forge->dropTable('product_order');
    }
}
