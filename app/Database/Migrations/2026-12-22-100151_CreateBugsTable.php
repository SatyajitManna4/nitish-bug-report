<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CreateBugsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'bugs_slno' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
                'unique'=>true,
            ],
            'bugs_id' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,],
                
            'bugs_reporter_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'bugs_developer_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'bugs_lead_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            
            'bugs_title' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'bugs_severity' => [
                'type'       => 'ENUM',
                'constraint' => ['high','low','critical','medium'],
                'default'    => 'low',
                'null'       =>false,
            ],
            'bugs_steps_to_reproduce' => [
                'type' => 'TEXT',
            ],
            'bugs_status' => [
                'type'       => 'ENUM',
                'constraint' => ['open','reopen','claimed','fixed','closed'],
                'default'    => 'open',
                'null'       =>false,
            ],
            'bugs_reason' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true, 
            ],
            'bugs_created_at' => [
                'type'    => 'TIMESTAMP',
                'default' => new RawSql('CURRENT_TIMESTAMP'),
            ],
            'bugs_updated_at' => [
                'type'    => 'TIMESTAMP',
                'null'    => true,
                'default' => null,
            ],

        ]);

        $this->forge->addKey('bugs_id', true);
        $this->forge->addForeignKey('bugs_reporter_id', 'users', 'users_id', 'CASCADE','RESTRICT');
        $this->forge->addForeignKey('bugs_developer_id', 'users', 'users_id','SET NULL', 'RESTRICT');
        $this->forge->addForeignKey('bugs_lead_id', 'users', 'users_id','SET NULL', 'RESTRICT');
        
        $this->forge->createTable('bugs');
    }

    public function down()
    {
        $this->forge->dropTable('bugs');
        
    }
}
