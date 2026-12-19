<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CreateUsersTable extends Migration
{
    public function up()
    {
        //
        $this->forge->addField([
            'users_id'=>[
               'type'=>'INT',
                'constraint'=>'11',
                'auto_increment'=>true,
                'unsigned'=>true,

            ],
            'users_name'=>[
                'type'=>'VARCHAR',
                'constraint'=>'100',
                'null'=>false,
            ],
            'users_email'=>[
                'type'=>'VARCHAR',
                'constraint'=>'100',
                'null'=>false,
                'unique'=>true,
            ],
            'users_password'=>[
                'type'=>'VARCHAR',
                'constraint'=>'100',
                'null'=>false,
            ],
            'users_role'=>[
                'type'=>'ENUM',
                'constraint'=>['reporter','developer','lead'],
                'null'=>false,

            ],
            'users_created_at'=>[
                'type'=>'TIMESTAMP',
                'default'=>new RawSql('CURRENT_TIMESTAMP'),
                
            ]
        ]);
        $this->forge->addKey('users_id',true);
        $this->forge->createTable('users');
    }

    public function down()
    {
        //
        $this->forge->dropTable('users');
    }
}
