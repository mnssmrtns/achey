<?php

use App\Models\ObjetoModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use Config\Filters;

/**
 * @internal
 */
final class ObjetosTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $migrate   = true;
    protected $refresh   = true;
    protected $namespace = 'App';

    protected function setUp(): void
    {
        parent::setUp();
        // O CSRF é testado manualmente; aqui ele atrapalharia os POSTs
        $filters = config(Filters::class);
        $filters->globals['before'] = array_diff($filters->globals['before'], ['csrf']);
    }

    private function dados(array $extra = []): array
    {
        return array_merge([
            'titulo'              => 'Carteira preta',
            'local_encontrado'    => 'Biblioteca',
            'data_encontro'       => date('Y-m-d'),
            'contato_responsavel' => 'Secretaria',
            'descricao'           => '',
        ], $extra);
    }

    public function testCadastroListagemEdicaoExclusao(): void
    {
        $this->post('cadastrar', $this->dados())->assertRedirectTo('objeto/1');
        $this->get('/')->assertSee('Carteira preta');

        $this->post('objeto/1/editar', $this->dados(['titulo' => 'Carteira marrom']))->assertRedirect();
        $this->seeInDatabase('objetos', ['id' => 1, 'titulo' => 'Carteira marrom', 'status' => 'Pendente']);

        $this->post('objeto/1/devolver')->assertRedirect();
        $this->seeInDatabase('objetos', ['id' => 1, 'status' => 'Devolvido']);

        $this->post('objeto/1/excluir')->assertRedirectTo('/');
        $this->dontSeeInDatabase('objetos', ['id' => 1]);
        $this->expectException(\CodeIgniter\Exceptions\PageNotFoundException::class);
        $this->get('objeto/1');
    }

    public function testValidacaoBloqueiaCamposObrigatorios(): void
    {
        $this->post('cadastrar', ['titulo' => 'ab', 'data_encontro' => '2999-01-01'])
            ->assertSessionHas('erros');
        $this->assertSame(0, (new ObjetoModel())->countAllResults());
    }

    public function testCadastroBloqueiaObjetoDuplicadoMesmoComCaixaEEspacosDiferentes(): void
    {
        $this->post('cadastrar', $this->dados())->assertRedirectTo('objeto/1');

        $this->post('cadastrar', $this->dados([
            'titulo'           => '  CARTEIRA   PRETA ',
            'local_encontrado' => ' biblioteca ',
        ]))->assertSessionHas('erros');

        $this->assertSame(1, (new ObjetoModel())->countAllResults());
    }

    public function testFotoFicaArmazenadaComoBlobNoSqliteEServidaPelaRota(): void
    {
        $conteudo = "\x89" . str_repeat('a', (5 * 1024 * 1024) - 1);
        $model    = new ObjetoModel();
        $model->insert($this->dados());
        $this->assertTrue($model->salvarFoto(1, $conteudo, 'image/png'));

        $db       = db_connect();
        $registro = $db->table('objetos')
            ->select('typeof(foto) AS armazenamento, foto', false)
            ->where('id', 1)
            ->get()
            ->getRowArray();

        $this->assertSame('blob', $registro['armazenamento']);
        $this->assertSame(5 * 1024 * 1024, strlen($registro['foto']));
        $this->assertSame($conteudo, $registro['foto']);

        $resposta = $this->get('objeto/foto/1');
        $resposta->assertStatus(200);
        $resposta->assertHeader('Content-Type', 'image/png');
        $this->assertSame($conteudo, $resposta->response()->getBody());
    }

    public function testDevolucaoPodeSerRevertidaEItemVoltaParaPendente(): void
    {
        $this->post('cadastrar', $this->dados())->assertRedirectTo('objeto/1');
        $this->post('objeto/1/devolver')->assertRedirect();
        $this->seeInDatabase('objetos', ['id' => 1, 'status' => 'Devolvido']);
        $this->get('objeto/1')->assertSee('Desfazer devolução');

        $this->post('objeto/1/reverter-devolucao')->assertRedirect();
        $this->seeInDatabase('objetos', ['id' => 1, 'status' => 'Pendente']);

        $this->post('objeto/1/reverter-devolucao')->assertRedirect();
        $this->assertSame('Este objeto ainda não foi marcado como devolvido.', session('erro'));
        $this->seeInDatabase('objetos', ['id' => 1, 'status' => 'Pendente']);
    }
}
