<?php

namespace App\Controllers;

use App\Models\ObjetoModel;
use CodeIgniter\Database\Exceptions\DataException;
use CodeIgniter\HTTP\Exceptions\HTTPException;
use CodeIgniter\RESTful\ResourceController;

class ObjetoController extends ResourceController
{
    protected $modelName = ObjetoModel::class;
    protected $format    = 'json';

    // GET /objetos?busca=carteira&status=Pendente
    public function index()
    {
        $busca  = $this->request->getGet('busca');
        $status = $this->request->getGet('status');

        $busca  = is_string($busca) ? trim($busca) : null;
        $status = is_string($status) ? trim($status) : null;

        if ($status !== null && $status !== '' && ! in_array($status, ObjetoModel::STATUS, true)) {
            return $this->failValidationErrors(['status' => 'Status deve ser Pendente ou Devolvido.']);
        }

        return $this->respond($this->model->buscar($busca, $status)->findAll());
    }

    // GET /objetos/(:num)
    public function show($id = null)
    {
        $objeto = $this->model->find($id);

        return $objeto
            ? $this->respond($objeto)
            : $this->failNotFound('Objeto não encontrado.');
    }

    // POST /objetos
    public function create()
    {
        $dados = $this->lerDados();

        if ($dados === null) {
            return $this->fail('O corpo da requisição não é um JSON válido.', 400);
        }

        unset($dados['status']); // novo objeto sempre nasce "Pendente" (default do banco)

        if (! $this->model->insert($dados)) {
            return $this->failValidationErrors($this->model->errors());
        }

        return $this->respondCreated(
            $this->model->find($this->model->getInsertID()),
            'Objeto cadastrado com sucesso.'
        );
    }

    // PUT/PATCH /objetos/(:num)
    public function update($id = null)
    {
        if (! $this->model->find($id)) {
            return $this->failNotFound('Objeto não encontrado.');
        }

        $dados = $this->lerDados(true);

        if ($dados === null) {
            return $this->fail('O corpo da requisição não é um JSON válido.', 400);
        }

        if ($dados === []) {
            return $this->fail('Nenhum dado foi enviado para atualização.', 400);
        }

        try {
            if (! $this->model->update($id, $dados)) {
                return $this->failValidationErrors($this->model->errors());
            }
        } catch (DataException) {
            // Só chegaram campos que não podem ser alterados (ex.: id, created_at)
            return $this->fail('Nenhum campo válido foi enviado para atualização.', 400);
        }

        return $this->respond($this->model->find($id));
    }

    // PATCH /objetos/(:num)/devolver
    public function devolver($id = null)
    {
        $objeto = $this->model->find($id);

        if (! $objeto) {
            return $this->failNotFound('Objeto não encontrado.');
        }

        if ($objeto['status'] === 'Devolvido') {
            return $this->fail('Este objeto já foi marcado como devolvido.', 409);
        }

        $this->model->update($id, ['status' => 'Devolvido']);

        return $this->respond($this->model->find($id));
    }

    // DELETE /objetos/(:num)
    public function delete($id = null)
    {
        if (! $this->model->find($id)) {
            return $this->failNotFound('Objeto não encontrado.');
        }

        $this->model->delete($id);

        return $this->respondDeleted(['id' => (int) $id], 'Objeto removido.');
    }

    /**
     * Lê o corpo da requisição (JSON ou formulário).
     * Retorna null quando o JSON enviado é inválido.
     */
    private function lerDados(bool $corpoBruto = false): ?array
    {
        try {
            $json = $this->request->getJSON(true);
        } catch (HTTPException) {
            return null;
        }

        if (is_array($json)) {
            return $json;
        }

        // PUT/PATCH em formulário não popula getPost(); precisa do corpo bruto
        $dados = $corpoBruto ? $this->request->getRawInput() : $this->request->getPost();

        return is_array($dados) ? $dados : [];
    }
}
