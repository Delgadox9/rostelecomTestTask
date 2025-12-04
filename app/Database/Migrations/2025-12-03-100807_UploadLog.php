<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UploadLog extends Migration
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
            'filename' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null' => false
            ],
            'fullpath' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null' => false
            ],
            'rowCount' => [
                'type'       => 'INT',
                'constraint'     => 8,
            ],
            'createdAt' => [
                'type' => 'DATETIME',
                'null' => false,
                'default' => 'now()'
            ],
            'updatedAt' => [
                'type' => 'DATETIME',
                'null' => false,
                'default' => 'now()',
            ],

        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('uploadLog');
    }

    public function down()
    {
        $this->forge->dropTable('uploadLog');
    }
}
