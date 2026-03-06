<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUserTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true,],
            'firstname'  => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'lastname'   => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'address'    => ['type' => 'VARCHAR', 'constraint' => 254, 'null' => true],
            'city'       => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'is_admin'   => ['type' => 'BOOLEAN', 'default' => false],

        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('user');
    }

    public function down()
    {
        $this->forge->dropTable('user');
    }
}
