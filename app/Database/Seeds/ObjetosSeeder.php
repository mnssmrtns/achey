<?php

namespace App\Database\Seeds;

use App\Models\ObjetoModel;
use CodeIgniter\Database\Seeder;

/** Dados de exemplo: php spark db:seed ObjetosSeeder */
class ObjetosSeeder extends Seeder
{
    public function run()
    {
        $model = new ObjetoModel();

        $exemplos = [
            ['titulo' => 'Carteira preta', 'descricao' => 'Couro, com RG e cartão do estudante.', 'local_encontrado' => 'Biblioteca', 'data_encontro' => date('Y-m-d', strtotime('-3 days')), 'contato_responsavel' => 'Secretaria - bloco A'],
            ['titulo' => 'Garrafa térmica azul', 'descricao' => 'Adesivo de banda na lateral.', 'local_encontrado' => 'Quadra esportiva', 'data_encontro' => date('Y-m-d', strtotime('-2 days')), 'contato_responsavel' => '(11) 98888-0000'],
            ['titulo' => 'Fone de ouvido sem fio', 'descricao' => 'Estojo branco.', 'local_encontrado' => 'Laboratório 3', 'data_encontro' => date('Y-m-d', strtotime('-1 day')), 'contato_responsavel' => 'coordenacao@escola.edu.br'],
        ];

        foreach ($exemplos as $objeto) {
            $model->insert($objeto);
        }
    }
}
