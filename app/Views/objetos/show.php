<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $o = $objeto ?>
<div class="row justify-content-center">
    <div class="col-12 col-lg-8 col-xl-7">
        <a href="<?= site_url('/') ?>" class="btn btn-link px-0 mb-2"><i class="bi bi-arrow-left me-1"></i>Voltar para a lista</a>
        <div class="card shadow-sm">
            <?php if (! empty($o['foto_tipo'])): ?>
            <img src="<?= site_url('objeto/foto/' . $o['id']) ?>" class="detail-photo" alt="<?= esc($o['titulo'], 'attr') ?>">
            <?php endif ?>
            <div class="card-body p-3 p-md-4">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                    <h1 class="h3 mb-0"><?= esc($o['titulo']) ?></h1>
                    <?= view('objetos/_status', ['status' => $o['status']]) ?>
                </div>
                <dl class="row mb-0">
                    <dt class="col-sm-4">Descrição</dt><dd class="col-sm-8"><?= $o['descricao'] ? nl2br(esc($o['descricao'])) : '—' ?></dd>
                    <dt class="col-sm-4">Local</dt><dd class="col-sm-8"><?= esc($o['local_encontrado']) ?></dd>
                    <dt class="col-sm-4">Data do achado</dt><dd class="col-sm-8"><?= date('d/m/Y', strtotime($o['data_encontro'])) ?></dd>
                    <dt class="col-sm-4">Contato</dt><dd class="col-sm-8"><?= esc($o['contato_responsavel']) ?></dd>
                    <dt class="col-sm-4">Cadastrado em</dt><dd class="col-sm-8"><?= date('d/m/Y H:i', strtotime($o['created_at'])) ?></dd>
                </dl>
            </div>
            <div class="card-footer bg-body d-flex flex-column flex-sm-row gap-2 p-3">
                <a class="btn btn-outline-secondary" href="<?= site_url('objeto/' . $o['id'] . '/editar') ?>"><i class="bi bi-pencil me-1"></i>Editar</a>
                <?= view('objetos/_acoes', ['o' => $o, 'tamanho' => '']) ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
