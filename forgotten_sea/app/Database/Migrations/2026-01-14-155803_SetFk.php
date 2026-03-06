<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class SetFk extends Migration
{
    public function up()
    {
        // Product → Category
        $this->forge->addForeignKey('category', 'category', 'id', 'CASCADE', 'RESTRICT', 'fk_product_category');
        $this->forge->processIndexes('product');

        // Orders → Users & Status
        //$this->forge->addForeignKey('user', 'user', 'id', 'CASCADE', 'RESTRICT', 'fk_order_user');
        //$this->forge->addForeignKey('status', 'status', 'id', 'CASCADE', 'RESTRICT', 'fk_order_status');
        //$this->forge->processIndexes('order');

        // ProductOrder → Orders & Product
        //$this->forge->addForeignKey('order', 'order', 'id', 'CASCADE', 'CASCADE', 'fk_product_order_order');
        //$this->forge->addForeignKey('product', 'product', 'id', 'CASCADE', 'RESTRICT', 'fk_product_order_product');
        //$this->forge->processIndexes('product_order');

        $this->forge->addForeignKey('id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->processIndexes('user');
    }

    public function down()
    {
        /*
        $this->forge->dropForeignKey('product', 'fk_product_category');
        $this->forge->dropForeignKey('order', 'fk_order_user');
        $this->forge->dropForeignKey('order', 'fk_order_status');
        $this->forge->dropForeignKey('product_order', 'fk_product_order_order');
        $this->forge->dropForeignKey('product_order', 'fk_product_order_product');
        */
    }
}
