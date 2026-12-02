<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\SQLite3\Connection;
use RuntimeException;

class ArmazenarFotosNoBanco extends Migration
{
    public function up()
    {
        $db = $this->db;
        if (! $db instanceof Connection) {
            throw new RuntimeException('O armazenamento de fotos requer uma conexão SQLite.');
        }

        $fotosLegadas = $this->db->table('objetos')
            ->select('id, foto')
            ->where('foto IS NOT NULL', null, false)
            ->where('foto !=', '')
            ->get()
            ->getResultArray();
        $fotosConvertidas = [];

        foreach ($fotosLegadas as $registro) {
            if (! preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/', $registro['foto'], $correspondencia)) {
                throw new RuntimeException('Nome de foto legado inválido; a migração foi interrompida.');
            }

            $caminho = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . 'objetos' . DIRECTORY_SEPARATOR . $registro['foto'];
            if (! is_file($caminho)) {
                throw new RuntimeException('Uma foto cadastrada não foi encontrada em writable/uploads/objetos.');
            }

            $conteudo = file_get_contents($caminho);
            if ($conteudo === false) {
                throw new RuntimeException('Não foi possível ler uma foto legada; a migração foi interrompida.');
            }

            $tipo = match ($correspondencia[1]) {
                'jpg'   => 'image/jpeg',
                'png'   => 'image/png',
                'webp'  => 'image/webp',
            };

            $fotosConvertidas[] = [
                'id'         => $registro['id'],
                'nomeAntigo' => $registro['foto'],
                'conteudo'   => $conteudo,
                'tipo'       => $tipo,
            ];
        }

        $this->forge->addColumn('objetos', [
            'foto_tipo' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
            ],
        ]);
        $this->forge->modifyColumn('objetos', [
            'foto' => [
                'type' => 'BLOB',
                'null' => true,
            ],
        ]);

        $tabela = $db->protectIdentifiers('objetos', true);
        $query  = $db->prepare(static fn ($db) => $db->query(
            "UPDATE {$tabela} SET foto = ?, foto_tipo = ? WHERE id = ?",
        ));

        foreach ($fotosConvertidas as $foto) {
            if (! $query->execute($foto['conteudo'], $foto['tipo'], $foto['id'])) {
                throw new RuntimeException('Não foi possível migrar uma foto para o banco de dados.');
            }
        }

        foreach ($fotosConvertidas as $foto) {
            $caminho = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . 'objetos' . DIRECTORY_SEPARATOR . $foto['nomeAntigo'];
            if (is_file($caminho) && ! unlink($caminho)) {
                log_message('error', 'Não foi possível remover a foto migrada {nome}.', ['nome' => $foto['nomeAntigo']]);
            }
        }
    }

    public function down()
    {
        $fotos = $this->db->table('objetos')
            ->select('id, foto, foto_tipo')
            ->where('foto IS NOT NULL', null, false)
            ->where('foto !=', '')
            ->get()
            ->getResultArray();

        $diretorio = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . 'objetos';
        if ($fotos !== [] && ! is_dir($diretorio) && ! mkdir($diretorio, 0750, true) && ! is_dir($diretorio)) {
            throw new RuntimeException('Não foi possível preparar a pasta para reverter as fotos.');
        }

        foreach ($fotos as $foto) {
            $extensao = match ($foto['foto_tipo']) {
                'image/jpeg' => 'jpg',
                'image/png'  => 'png',
                'image/webp' => 'webp',
                default      => throw new RuntimeException('O tipo de uma foto não é compatível com a reversão.'),
            };

            $nome = bin2hex(random_bytes(16)) . '.' . $extensao;
            $caminho = $diretorio . DIRECTORY_SEPARATOR . $nome;
            if (file_put_contents($caminho, $foto['foto'], LOCK_EX) === false) {
                throw new RuntimeException('Não foi possível gravar uma foto ao reverter a migração.');
            }

            $this->db->table('objetos')
                ->where('id', $foto['id'])
                ->update(['foto' => $nome]);
        }

        $this->forge->dropColumn('objetos', 'foto_tipo');
        $this->forge->modifyColumn('objetos', [
            'foto' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
        ]);
    }
}
