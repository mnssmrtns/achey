<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AdicionarFotoAObjetos extends Migration
{
    public function up()
    {
        $this->forge->addColumn('objetos', [
            'foto' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('objetos', 'foto');
    }
}
