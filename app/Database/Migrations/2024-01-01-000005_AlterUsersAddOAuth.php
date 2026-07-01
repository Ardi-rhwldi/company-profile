<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterUsersAddOAuth extends Migration
{
    public function up()
    {
        $fields = [
            'google_id' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'default'    => null,
                'after'      => 'role',
            ],
            'avatar' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'default'    => null,
                'after'      => 'google_id',
            ],
            'login_type' => [
                'type'       => 'ENUM',
                'constraint' => ['manual', 'google'],
                'default'    => 'manual',
                'after'      => 'avatar',
            ],
            'last_login' => [
                'type'    => 'DATETIME',
                'null'    => true,
                'default' => null,
                'after'   => 'login_type',
            ],
            'is_active' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
                'after'      => 'last_login',
            ],
        ];

        $this->forge->addColumn('users', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('users', ['google_id', 'avatar', 'login_type', 'last_login', 'is_active']);
    }
}
