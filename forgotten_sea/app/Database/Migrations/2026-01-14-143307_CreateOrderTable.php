<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateOrderTable extends Migration
{
  public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 10,
                'unsigned'       => true,
                'auto_increment' => true,
                'null'           => false
            ],
            'user' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
                'null'       => false
            ],
            'date' => [
                'type' => 'DATE',
                'null' => false
            ],
            'amount' => [
                'type'       => 'DECIMAL',
                'constraint' => '20,2',
                'unsigned'   => true,
                'null'       => false
            ],
            'status' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
                'null'       => false
            ]
        ]);

        $this->forge->addKey('id', true);

        // $this->forge->addForeignKey('user', 'user', 'id');
        // $this->forge->addForeignKey('status', 'status', 'id');

        $this->forge->createTable('order');
    }

    public function down()
    {
        $this->forge->dropTable('order');
    }
}
