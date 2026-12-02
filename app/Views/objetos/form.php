<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-12 col-lg-8 col-xl-7">
        <h1 class="h3 mb-3"><?= $modo === 'editar' ? 'Editar objeto' : 'Cadastrar objeto' ?></h1>
        <?php if ($erros): ?>
        <div class="alert alert-danger" role="alert">Corrija os campos destacados abaixo.</div>
        <?php endif ?>

        <?php
        $acao  = $modo === 'editar' ? site_url('objeto/' . $objeto['id'] . '/editar') : site_url('cadastrar');
        $valor = static fn (string $campo) => esc(old($campo, $objeto[$campo] ?? ''), 'attr');
        $cls   = static fn (string $campo) => 'form-control' . (isset($erros[$campo]) ? ' is-invalid' : '');
        $msg   = static fn (string $campo, string $padrao) => esc($erros[$campo] ?? $padrao);
        ?>
        <form method="post" action="<?= $acao ?>" enctype="multipart/form-data" class="card shadow-sm needs-validation" novalidate>
            <?= csrf_field() ?>
            <div class="card-body p-3 p-md-4">
                <div class="row g-3">
                    <div class="col-12">
                        <label for="titulo" class="form-label">Título *</label>
                        <input type="text" class="<?= $cls('titulo') ?>" id="titulo" name="titulo" value="<?= $valor('titulo') ?>" minlength="3" maxlength="100" required placeholder="Ex.: Carteira preta">
                        <div class="invalid-feedback"><?= $msg('titulo', 'Informe um título (3 a 100 caracteres).') ?></div>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="local_encontrado" class="form-label">Local onde foi encontrado *</label>
                        <input type="text" class="<?= $cls('local_encontrado') ?>" id="local_encontrado" name="local_encontrado" value="<?= $valor('local_encontrado') ?>" maxlength="100" required placeholder="Ex.: Biblioteca">
                        <div class="invalid-feedback"><?= $msg('local_encontrado', 'Informe o local.') ?></div>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="data_encontro" class="form-label">Data em que foi encontrado *</label>
                        <input type="date" class="<?= $cls('data_encontro') ?>" id="data_encontro" name="data_encontro" value="<?= $valor('data_encontro') ?>" max="<?= date('Y-m-d') ?>" required>
                        <div class="invalid-feedback"><?= $msg('data_encontro', 'Informe uma data válida (não futura).') ?></div>
                    </div>
                    <div class="col-12">
                        <label for="contato_responsavel" class="form-label">Contato do responsável *</label>
                        <input type="text" class="<?= $cls('contato_responsavel') ?>" id="contato_responsavel" name="contato_responsavel" value="<?= $valor('contato_responsavel') ?>" maxlength="100" required placeholder="Telefone, e-mail ou setor">
                        <div class="invalid-feedback"><?= $msg('contato_responsavel', 'Informe um contato.') ?></div>
                    </div>
                    <div class="col-12">
                        <label for="descricao" class="form-label">Descrição</label>
                        <textarea class="<?= $cls('descricao') ?>" id="descricao" name="descricao" rows="4" placeholder="Cor, marca, características…"><?= esc(old('descricao', $objeto['descricao'] ?? '')) ?></textarea>
                        <div class="invalid-feedback"><?= $msg('descricao', '') ?></div>
                    </div>
                    <div class="col-12">
                        <label for="foto" class="form-label">Foto do objeto</label>
                        <?php if (! empty($objeto['foto_tipo'])): ?>
                        <div class="mb-2"><img src="<?= site_url('objeto/foto/' . $objeto['id']) ?>" class="form-photo-preview" alt="Foto atual de <?= esc($objeto['titulo'], 'attr') ?>"></div>
                        <?php endif ?>
                        <input type="file" class="<?= $cls('foto') ?>" id="foto" name="foto" accept="image/jpeg,image/png,image/webp">
                        <div class="form-text">JPG, PNG ou WEBP, até 5 MB. Selecione uma nova foto para substituir a atual.</div>
                        <div class="invalid-feedback"><?= $msg('foto', 'Selecione uma imagem JPG, PNG ou WEBP de até 5 MB.') ?></div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-body d-flex flex-column-reverse flex-sm-row justify-content-end gap-2 p-3">
                <a href="<?= $modo === 'editar' ? site_url('objeto/' . $objeto['id']) : site_url('/') ?>" class="btn btn-outline-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Salvar</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
