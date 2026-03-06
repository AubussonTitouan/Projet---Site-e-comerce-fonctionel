<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProductTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => array(
                'type' => 'INT',
                'auto_increment' => true,
                'null' => FALSE
            ),
            'name' => array(
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => FALSE
            ),
            'price' => array(
                'type' => 'DECIMAL',
                'null' => FALSE
            ),
            'category' => array(
                'type' => 'INT',
                'null' => TRUE
            ),
            'stock' => array(
                'type' => 'INT',
                'default' => 0
            ),
            'image' => array(
                'type' => 'VARCHAR',
                'constraint' => 254,
            ),
            'description' => array(
                'type' => 'TEXT'
            )
        ]);

        $this->forge->addKey('id', true);
        //$this->forge->addForeignKey('category', 'category', 'id')
        $this->forge->createTable('product');
    }

    public function down()
    {
        $this->forge->dropTable('product');
    }
}
