<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
class CriarTabelaObjetos extends Migration // Esse erro é inofensivo e pode ser ignorado

{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INTEGER',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'titulo' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'descricao' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'local_encontrado' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'data_encontro' => [
                'type' => 'DATE',
            ],
            'contato_responsavel' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'status' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'Pendente',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('objetos');
    }

    public function down()
    {
        $this->forge->dropTable('objetos');
    }
}
