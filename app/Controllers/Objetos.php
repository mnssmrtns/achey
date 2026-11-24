<?php

namespace App\Controllers;

use App\Models\ObjetoModel;
use CodeIgniter\RESTful\ResourceController;

class Objetos extends ResourceController
{
    protected $modelName = ObjetoModel::class;
    protected $format    = 'json';

    // GET /objetos?busca=carteira&status=Pendente
    public function index()
    {
        $busca  = $this->request->getGet('busca');
        $status = $this->request->getGet('status');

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
        $dados = $this->request->getJSON(true) ?? $this->request->getPost();
        unset($dados['status']); // novo objeto sempre nasce "Pendente" (default do banco)

        if (! $this->model->insert($dados)) {
            return $this->failValidationErrors($this->model->errors());
        }

        return $this->respondCreated($this->model->find($this->model->getInsertID()));
    }

    // PUT/PATCH /objetos/(:num)
    public function update($id = null)
    {
        if (! $this->model->find($id)) {
            return $this->failNotFound('Objeto não encontrado.');
        }

        $dados = $this->request->getJSON(true) ?? $this->request->getRawInput();

        if (! $this->model->update($id, $dados)) {
            return $this->failValidationErrors($this->model->errors());
        }

        return $this->respond($this->model->find($id));
    }

    // PATCH /objetos/(:num)/devolver
    public function devolver($id = null)
    {
        if (! $this->model->find($id)) {
            return $this->failNotFound('Objeto não encontrado.');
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
}
