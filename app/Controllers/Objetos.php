<?php

namespace App\Controllers;

use App\Models\ObjetoModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\Files\UploadedFile;
use RuntimeException;

/**
 * CRUD de objetos achados. Recebe os formulários (POST),
 * valida pelo Model e devolve as Views.
 */
class Objetos extends BaseController
{
    private const CAMPOS = ['titulo', 'descricao', 'local_encontrado', 'data_encontro', 'contato_responsavel'];

    private ObjetoModel $model;

    public function __construct()
    {
        $this->model = new ObjetoModel();
    }

    // GET /?busca=&status=
    public function index(): string
    {
        $busca  = trim((string) $this->request->getGet('busca'));
        $status = (string) $this->request->getGet('status');

        if (! in_array($status, ObjetoModel::STATUS, true)) {
            $status = '';
        }

        return view('objetos/index', [
            'titulo'  => 'Achados e perdidos',
            'pagina'  => 'lista',
            'objetos' => $this->model->buscar($busca, $status)->findAll(),
            'busca'   => $busca,
            'status'  => $status,
        ]);
    }

    // GET /objeto/{id}
    public function detalhes(int $id): string
    {
        return view('objetos/show', [
            'titulo' => 'Detalhes do objeto',
            'pagina' => 'detalhe',
            'objeto' => $this->buscarOu404($id),
        ]);
    }

    // GET /cadastrar
    public function novo(): string
    {
        return $this->formulario('criar', []);
    }

    // POST /cadastrar
    public function salvar()
    {
        $dados = $this->dadosDoFormulario();

        if ($this->model->temDuplicado($dados)) {
            return redirect()->back()->withInput()->with('erros', [
                'titulo' => 'Já existe um objeto com este título, local e data.',
            ]);
        }

        $foto = $this->request->getFile('foto');
        if ($erroFoto = $this->erroDaFoto($foto)) {
            return redirect()->back()->withInput()->with('erros', ['foto' => $erroFoto]);
        }

        $conteudoFoto = null;
        $tipoFoto     = null;
        if ($foto !== null && $this->temFoto($foto)) {
            $conteudoFoto = $this->conteudoDaFoto($foto);
            $tipoFoto     = $foto->getMimeType();
        }

        $db = db_connect();
        $db->transBegin();

        if (! $this->model->insert($dados)) {
            $db->transRollback();

            return redirect()->back()->withInput()->with('erros', $this->model->errors());
        }

        $id = (int) $this->model->getInsertID();
        if ($conteudoFoto !== null) {
            if ($tipoFoto === null || ! $this->model->salvarFoto($id, $conteudoFoto, $tipoFoto)) {
                $db->transRollback();
                throw new RuntimeException('Não foi possível salvar a foto no banco de dados.');
            }
        }

        if (! $db->transCommit()) {
            throw new RuntimeException('Não foi possível confirmar o cadastro do objeto.');
        }

        return redirect()->to('objeto/' . $id)
            ->with('sucesso', 'Objeto cadastrado com sucesso.');
    }

    // GET /objeto/{id}/editar
    public function editar(int $id): string
    {
        return $this->formulario('editar', $this->buscarOu404($id));
    }

    // POST /objeto/{id}/editar
    public function atualizar(int $id)
    {
        $this->buscarOu404($id);
        $dados  = $this->dadosDoFormulario();

        if ($this->model->temDuplicado($dados, $id)) {
            return redirect()->back()->withInput()->with('erros', [
                'titulo' => 'Já existe um objeto com este título, local e data.',
            ]);
        }

        $foto = $this->request->getFile('foto');
        if ($erroFoto = $this->erroDaFoto($foto)) {
            return redirect()->back()->withInput()->with('erros', ['foto' => $erroFoto]);
        }

        $conteudoFoto = null;
        $tipoFoto     = null;
        if ($foto !== null && $this->temFoto($foto)) {
            $conteudoFoto = $this->conteudoDaFoto($foto);
            $tipoFoto     = $foto->getMimeType();
        }

        $db = db_connect();
        $db->transBegin();

        if (! $this->model->update($id, $dados)) {
            $db->transRollback();

            return redirect()->back()->withInput()->with('erros', $this->model->errors());
        }

        if ($conteudoFoto !== null) {
            if ($tipoFoto === null || ! $this->model->salvarFoto($id, $conteudoFoto, $tipoFoto)) {
                $db->transRollback();
                throw new RuntimeException('Não foi possível salvar a foto no banco de dados.');
            }
        }

        if (! $db->transCommit()) {
            throw new RuntimeException('Não foi possível confirmar a atualização do objeto.');
        }

        return redirect()->to('objeto/' . $id)->with('sucesso', 'Objeto atualizado.');
    }

    // GET /objeto/foto/{id}
    public function foto(int $id)
    {
        $objeto = $this->model->select('foto, foto_tipo')->find($id);
        if (! $objeto || empty($objeto['foto']) || ! \in_array($objeto['foto_tipo'], ['image/jpeg', 'image/png', 'image/webp'], true)) {
            throw PageNotFoundException::forPageNotFound('Foto não encontrada.');
        }

        return $this->response
            ->setContentType($objeto['foto_tipo'], '')
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setHeader('Cache-Control', 'public, max-age=86400')
            ->setBody($objeto['foto']);
    }

    // POST /objeto/{id}/devolver
    public function devolver(int $id)
    {
        $objeto = $this->buscarOu404($id);

        if ($objeto['status'] === 'Devolvido') {
            return redirect()->back()->with('erro', 'Este objeto já foi marcado como devolvido.');
        }

        $this->model->update($id, ['status' => 'Devolvido']);

        return redirect()->back()->with('sucesso', 'Objeto marcado como devolvido.');
    }

    // POST /objeto/{id}/reverter-devolucao
    public function reverterDevolucao(int $id)
    {
        $objeto = $this->buscarOu404($id);

        if ($objeto['status'] !== 'Devolvido') {
            return redirect()->back()->with('erro', 'Este objeto ainda não foi marcado como devolvido.');
        }

        if (! $this->model->update($id, ['status' => 'Pendente'])) {
            return redirect()->back()->with('erro', 'Não foi possível reverter a devolução do objeto.');
        }

        return redirect()->back()->with('sucesso', 'Devolução revertida; o objeto voltou para Pendente.');
    }

    // POST /objeto/{id}/excluir
    public function excluir(int $id)
    {
        $this->buscarOu404($id);
        $this->model->delete($id);

        return redirect()->to('/')->with('sucesso', 'Objeto removido.');
    }

    private function formulario(string $modo, array $objeto): string
    {
        return view('objetos/form', [
            'titulo' => $modo === 'editar' ? 'Editar objeto' : 'Cadastrar objeto',
            'pagina' => 'form',
            'modo'   => $modo,
            'objeto' => $objeto,
            'erros'  => session('erros') ?? [],
        ]);
    }

    /** Só os campos editáveis; o status nunca vem do formulário. */
    private function dadosDoFormulario(): array
    {
        $dados = [];
        foreach (self::CAMPOS as $campo) {
            $dados[$campo] = trim((string) $this->request->getPost($campo));
        }

        return $dados;
    }

    private function temFoto(?UploadedFile $foto): bool
    {
        return $foto !== null && $foto->getError() !== UPLOAD_ERR_NO_FILE;
    }

    private function erroDaFoto(?UploadedFile $foto): ?string
    {
        if ($foto === null) {
            $limitePost = $this->bytesDoLimiteIni((string) ini_get('post_max_size'));
            $tamanhoPost = (int) $this->request->getServer('CONTENT_LENGTH');
            if ($limitePost > 0 && $tamanhoPost > $limitePost) {
                return 'O envio ultrapassou o limite post_max_size do PHP. Configure esse limite para pelo menos 8M.';
            }

            return null;
        }

        if ($foto->getError() === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($foto->getError() === UPLOAD_ERR_INI_SIZE) {
            return 'O PHP rejeitou a foto: upload_max_filesize está em ' . ini_get('upload_max_filesize') . '. Configure-o para pelo menos 5M.';
        }

        if ($foto->getError() === UPLOAD_ERR_FORM_SIZE) {
            return 'A foto ultrapassou o limite permitido pelo formulário.';
        }

        if (! $foto->isValid()) {
            return 'Não foi possível enviar a foto. Tente novamente.';
        }

        if ($foto->getSize() > 5 * 1024 * 1024) {
            return 'A foto deve ter no máximo 5 MB.';
        }

        if (! \in_array($foto->getMimeType(), ['image/jpeg', 'image/png', 'image/webp'], true)) {
            return 'Envie uma imagem JPG, PNG ou WEBP.';
        }

        return null;
    }

    private function bytesDoLimiteIni(string $limite): int
    {
        if (! preg_match('/^\s*(\d+)\s*([KMG]?)\s*$/i', $limite, $partes)) {
            return 0;
        }

        $multiplicador = match (strtoupper($partes[2])) {
            'K'     => 1024,
            'M'     => 1024 ** 2,
            'G'     => 1024 ** 3,
            default => 1,
        };

        return (int) $partes[1] * $multiplicador;
    }

    private function conteudoDaFoto(UploadedFile $foto): string
    {
        $conteudo = file_get_contents($foto->getTempName());
        if ($conteudo === false) {
            throw new RuntimeException('Não foi possível ler a foto enviada.');
        }

        return $conteudo;
    }

    private function buscarOu404(int $id): array
    {
        $objeto = $this->model->find($id);

        if (! $objeto) {
            throw PageNotFoundException::forPageNotFound('Objeto não encontrado.');
        }

        return $objeto;
    }
}
