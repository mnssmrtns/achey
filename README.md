# Achey — Achados e Perdidos

Aplicação web para cadastrar, consultar e devolver **objetos achados**. Quem encontra um item registra onde e quando o achou e deixa um contato; quem perdeu pode buscar na lista. Quando o dono aparece, o objeto é marcado como **Devolvido**.

Projeto em **CodeIgniter 4** no padrão **MVC**: os formulários HTML são enviados por `POST` ao controller, validados no model e salvos em um banco **SQLite** local (um arquivo, sem servidor de banco). As telas usam **Bootstrap 5**.

## Funcionalidades

- Listar objetos em cards, com busca por título, descrição ou local
- Filtrar por status (**Pendente** ou **Devolvido**)
- Cadastrar objeto, com validação no navegador e no servidor (mensagens em português ao lado de cada campo)
- Anexar uma foto JPG, PNG ou WEBP (até 5 MB) ao objeto
- Impedir cadastros duplicados com mesmo título, local e data (ignorando caixa e espaços)
- Ver detalhes, editar e excluir (com confirmação)
- Marcar objeto como devolvido e reverter a ação em caso de engano ou conflito
- Layout responsivo (celular, tablet e desktop), com avisos (toasts) de sucesso e erro

## Tecnologias

| Camada | Tecnologia |
| --- | --- |
| Back-end | PHP 8.2+ e CodeIgniter 4.7 |
| Banco de dados | SQLite 3 (arquivo `writable/database.db`) |
| Front-end | Views PHP, Bootstrap 5.3 e Bootstrap Icons |
| Dependências | Composer |
| Testes | PHPUnit 10 (inclui teste do CRUD completo) |

Bootstrap e Bootstrap Icons são carregados por CDN (jsDelivr), então as telas precisam de internet para ficar estilizadas.
O visual usa a fonte Jaro nos títulos e a paleta verde `#0DFF00`, branco e preto. As fotos são salvas como BLOBs no SQLite, sem arquivos de imagem separados.

## Pré-requisitos

- PHP **8.2 ou superior** com as extensões `intl`, `mbstring`, `sqlite3` e `json`
- [Composer](https://getcomposer.org/) (só se a pasta `vendor/` não vier junto)

Não é preciso instalar MySQL nem outro servidor de banco.

> **Windows:** no `php.ini`, tire o `;` do início das linhas `extension=intl`, `extension=mbstring`, `extension=sqlite3` e `extension=pdo_sqlite`. Confira com `php -m`.

## Instalação e execução

```bash
# 1. Entrar na pasta do projeto
git clone https://github.com/mnssmrtns/achey.git
cd achey

# 2. Instalar dependências (pule se a pasta vendor/ já existir)
composer install

# 3. Criar o arquivo de ambiente (no Windows: copy env .env)
cp env .env

# 4. Criar o banco SQLite e a tabela
php spark migrate

# 5. (Opcional) Cadastrar objetos de exemplo
php spark db:seed ObjetosSeeder

# 6. Subir o servidor com limite de upload para fotos de até 5 MB
php -d upload_max_filesize=5M -d post_max_size=8M spark serve
```

Acesse **http://localhost:8080**.

O banco é criado automaticamente em `writable/database.db`. Para zerar os dados, apague esse arquivo e rode `php spark migrate` de novo.

Se usar outra porta, mantenha os limites de upload: `php -d upload_max_filesize=5M -d post_max_size=8M spark serve --port 8081`. Ajuste `app.baseURL` no `.env`.

> Em servidor próprio (Apache/Nginx), aponte a raiz do site para a pasta `public/`, e não para a raiz do projeto. A pasta `writable/` precisa ter permissão de escrita.
> O arquivo `public/.user.ini` ajusta os limites para PHP-FPM/FastCGI. Em Apache com mod_php, configure `upload_max_filesize=5M` e `post_max_size=8M` no `php.ini` e reinicie o servidor.

## Telas

| Método | Rota | O que faz |
| --- | --- | --- |
| GET | `/?busca=&status=` | Lista em cards, com busca e filtro de status (RF02) |
| GET | `/cadastrar` | Formulário de cadastro |
| POST | `/cadastrar` | Salva o novo objeto, que nasce como `Pendente` (RF01) |
| GET | `/objeto/foto/{id}` | Exibe a foto cadastrada para o objeto |
| GET | `/objeto/{id}` | Detalhes do objeto |
| GET | `/objeto/{id}/editar` | Formulário de edição preenchido |
| POST | `/objeto/{id}/editar` | Salva as alterações (RF03) |
| POST | `/objeto/{id}/devolver` | Marca como `Devolvido` |
| POST | `/objeto/{id}/reverter-devolucao` | Reverte para `Pendente` |
| POST | `/objeto/{id}/excluir` | Exclui, após confirmação em modal (RF04) |

As rotas ficam em `app/Config/Routes.php` e apontam para o controller `Objetos`. Se a validação falhar (RF05), o usuário volta ao formulário com os dados preenchidos e a mensagem de erro em cada campo. Todos os formulários levam token CSRF.

As telas ficam em `app/Views/` e usam um layout único (`layouts/main.php`) com navbar que recolhe em menu hambúrguer no celular. Os cards se reorganizam em 1, 2 ou 3 colunas conforme a largura da tela.

## Modelo de dados

Tabela `objetos`, criada pela migration em `app/Database/Migrations/` (`php spark migrate`):

| Campo | Tipo | Regra |
| --- | --- | --- |
| `id` | INT, PK, auto incremento | |
| `titulo` | VARCHAR(100) | obrigatório, mínimo de 3 caracteres |
| `descricao` | TEXT | opcional |
| `local_encontrado` | VARCHAR(100) | obrigatório |
| `data_encontro` | DATE | obrigatório, data válida e não futura |
| `contato_responsavel` | VARCHAR(100) | obrigatório |
| `foto` | BLOB, opcional | Bytes da imagem JPG, PNG ou WEBP |
| `foto_tipo` | VARCHAR(20), opcional | Tipo MIME da imagem |
| `status` | VARCHAR(20) | `Pendente` (padrão) ou `Devolvido` |
| `created_at`, `updated_at` | DATETIME | preenchidos automaticamente |

## Estrutura do projeto

```text
achey/
├── app/
│   ├── Config/Routes.php            # rotas
│   ├── Config/Database.php          # conexão SQLite
│   ├── Controllers/Objetos.php      # CRUD: recebe formulários e devolve as views
│   ├── Models/ObjetoModel.php       # validações e busca
│   ├── Validation/RegrasAchey.php   # regra "data não futura"
│   ├── Database/Migrations/         # criação da tabela objetos
│   ├── Database/Seeds/              # dados de exemplo
│   └── Views/
│       ├── layouts/main.php         # layout base (navbar, avisos, modal)
│       └── objetos/                 # index, form, show e parciais
├── public/                          # index.php e assets/css
├── writable/database.db             # banco SQLite (gerado pelo migrate)
├── tests/                           # testes (PHPUnit)
├── env                              # modelo do .env
└── composer.json
```

## Testes

```bash
composer test
```

Os testes usam um SQLite em memória, então não mexem no banco da aplicação.

## Equipe

| Nome                        | Responsabilidade                      |
| --------------------------- | ------------------------------------- |
| _Manassés, Pedro e Roberto_ | Back-end (controllers, model e banco) |
| _Lázaro,Stanley_                    | Views (Bootstrap 5) e documentação    |

## Licença

Distribuído sob a licença MIT. Veja o arquivo [LICENSE](LICENSE).