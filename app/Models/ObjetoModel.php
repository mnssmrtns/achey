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
        'data_encontro'       => 'required|valid_date[Y-m-d]',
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
            'valid_date' => 'Use o formato AAAA-MM-DD.',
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

        return $this->orderBy('created_at', 'DESC');
    }
}
