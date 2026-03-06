<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateNewsletterTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => array(
                'type' => 'INT',
                'auto_increment' => true,
                'null' => FALSE
            ),
            'email' => array(
                'type' => 'VARCHAR',
                'constraint' => 254,
                'null' => FALSE
            )
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('newsletter');
    }

    public function down()
    {
        $this->forge->dropTable('newsletter');
    }
}
