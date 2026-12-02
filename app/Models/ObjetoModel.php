<?php

namespace App\Models;

use CodeIgniter\Model;

class ObjetoModel extends Model
{
    protected $table            = 'objetos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;

    protected $allowedFields = [
        'titulo',
        'descricao',
        'local_encontrado',
        'data_encontro', // nome conforme a migration atual
        'contato_responsavel',
        'foto',
        'foto_tipo',
        'status',
    ];

    // created_at / updated_at preenchidos automaticamente
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public const STATUS = ['Pendente', 'Devolvido'];

    protected $validationRules = [
        'titulo'              => 'required|min_length[3]|max_length[100]',
        'descricao'           => 'permit_empty|string',
        'local_encontrado'    => 'required|max_length[100]',
        'data_encontro'       => 'required|valid_date[Y-m-d]|data_nao_futura',
        'contato_responsavel' => 'required|max_length[100]',
        'status'              => 'permit_empty|in_list[Pendente,Devolvido]',
    ];

    protected $validationMessages = [
        'titulo' => [
            'required'   => 'Informe o título do objeto.',
            'min_length' => 'O título deve ter ao menos 3 caracteres.',
            'max_length' => 'O título deve ter no máximo 100 caracteres.',
        ],
        'descricao' => [
            'string' => 'A descrição deve ser um texto.',
        ],
        'local_encontrado' => [
            'required'   => 'Informe onde o objeto foi encontrado.',
            'max_length' => 'O local deve ter no máximo 100 caracteres.',
        ],
        'data_encontro' => [
            'required'   => 'Informe a data em que o objeto foi encontrado.',
            'valid_date'      => 'Informe uma data válida.',
            'data_nao_futura' => 'A data não pode estar no futuro.',
        ],
        'contato_responsavel' => [
            'required'   => 'Informe um contato do responsável.',
            'max_length' => 'O contato deve ter no máximo 100 caracteres.',
        ],
        'status' => [
            'in_list' => 'Status deve ser Pendente ou Devolvido.',
        ],
    ];

    /** Busca por título, descrição ou local, com filtro opcional de status. */
    public function buscar(?string $termo = null, ?string $status = null)
    {
        $this->select('id, titulo, descricao, local_encontrado, data_encontro, status, foto_tipo');

        if ($termo) {
            $this->groupStart()
                ->like('titulo', $termo)
                ->orLike('descricao', $termo)
                ->orLike('local_encontrado', $termo)
                ->groupEnd();
        }
        if ($status) {
            $this->where('status', $status);
        }

        return $this->orderBy('created_at', 'DESC')->orderBy('id', 'DESC');
    }

    /**
     * Dois registros representam o mesmo item quando título, local e data
     * coincidem, desconsiderando diferenças de caixa e espaços excedentes.
     */
    public function temDuplicado(array $dados, ?int $ignorarId = null): bool
    {
        if (empty($dados['titulo']) || empty($dados['local_encontrado']) || empty($dados['data_encontro'])) {
            return false;
        }

        $registros = $this->db->table($this->table)
            ->select('id, titulo, local_encontrado')
            ->where('data_encontro', $dados['data_encontro'])
            ->get()
            ->getResultArray();

        $titulo = $this->normalizarTexto((string) $dados['titulo']);
        $local  = $this->normalizarTexto((string) $dados['local_encontrado']);

        foreach ($registros as $registro) {
            if ($ignorarId !== null && (int) $registro['id'] === $ignorarId) {
                continue;
            }

            if (
                $this->normalizarTexto($registro['titulo']) === $titulo
                && $this->normalizarTexto($registro['local_encontrado']) === $local
            ) {
                return true;
            }
        }

        return false;
    }

    public function salvarFoto(int $id, string $conteudo, string $tipo): bool
    {
        $tabela = $this->db->protectIdentifiers($this->table, true);
        $query  = $this->db->prepare(static fn ($db) => $db->query(
            "UPDATE {$tabela} SET foto = ?, foto_tipo = ? WHERE id = ?",
        ));

        return $query->execute($conteudo, $tipo, $id) !== false;
    }

    private function normalizarTexto(string $texto): string
    {
        $texto = preg_replace('/\s+/u', ' ', trim($texto)) ?? trim($texto);

        return mb_strtolower($texto, 'UTF-8');
    }
}
