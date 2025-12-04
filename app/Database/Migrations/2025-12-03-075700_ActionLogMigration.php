<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ActionLogMigration extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 5,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'type' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null' => false
            ],
            'date' => [
                'type' => 'DATETIME',
                'null' => false,
                'default' => 'now()'
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('actionLog');
    }

    public function down()
    {
        $this->forge->dropTable('actionLog');
    }
}
