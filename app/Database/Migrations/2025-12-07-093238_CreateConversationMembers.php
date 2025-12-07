<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateConversationMembersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'auto_increment' => true],
            'conversation_id' => ['type' => 'INT'],
            'user_id'         => ['type' => 'INT'],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('conversation_members');
    }

    public function down()
    {
        $this->forge->dropTable('conversation_members');
    }
}
