<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMessageStatusTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'auto_increment' => true],
            'message_id' => ['type' => 'INT'],
            'user_id'    => ['type' => 'INT'],
            'status'     => ['type' => 'ENUM', 'constraint' => ['sent','delivered','seen','failed'], 'default' => 'sent'],
            'seen_at'    => ['type' => 'DATETIME', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('message_status');
    }

    public function down()
    {
        $this->forge->dropTable('message_status');
    }
}
