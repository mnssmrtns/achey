<?php

namespace App\Controllers;

/**
 * Renderiza as telas. Os dados são carregados no navegador
 * pela API REST em /objetos (ObjetoController).
 */
class Paginas extends BaseController
{
    public function index(): string
    {
        return view('objetos/index', ['titulo' => 'Achados e perdidos', 'pagina' => 'lista']);
    }

    public function cadastrar(): string
    {
        return view('objetos/form', ['titulo' => 'Cadastrar objeto', 'pagina' => 'form', 'modo' => 'criar']);
    }

    public function detalhes(int $id): string
    {
        return view('objetos/show', ['titulo' => 'Detalhes do objeto', 'pagina' => 'detalhe', 'id' => $id]);
    }

    public function editar(int $id): string
    {
        return view('objetos/form', ['titulo' => 'Editar objeto', 'pagina' => 'form', 'modo' => 'editar', 'id' => $id]);
    }
}
