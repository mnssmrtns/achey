<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4">
    <div>
        <h1 class="h3 mb-0">Achados e perdidos</h1>
        <p class="text-body-secondary mb-0">Procure um objeto perdido ou cadastre um que você encontrou.</p>
    </div>
    <a href="<?= site_url('cadastrar') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Cadastrar objeto</a>
</div>

<form method="get" action="<?= site_url('/') ?>" class="row g-2 mb-4" role="search">
    <div class="col-12 col-md-7">
        <div class="input-group search-box">
            <input type="search" name="busca" value="<?= esc($busca, 'attr') ?>" class="form-control" placeholder="Buscar por título, descrição ou local" aria-label="Buscar">
            <button type="submit" class="btn btn-primary search-submit" aria-label="Buscar"><i class="bi bi-search"></i></button>
        </div>
    </div>
    <div class="col-8 col-md-3">
        <select name="status" class="form-select" aria-label="Filtrar por status" onchange="this.form.submit()">
            <option value="">Todos os status</option>
            <?php foreach (\App\Models\ObjetoModel::STATUS as $s): ?>
            <option <?= $status === $s ? 'selected' : '' ?>><?= $s ?></option>
            <?php endforeach ?>
        </select>
    </div>
    <div class="col-4 col-md-2"><button class="btn btn-outline-primary w-100">Filtrar</button></div>
</form>

<?php if (empty($objetos)): ?>
<div class="text-center py-5 text-body-secondary">
    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
    <?= ($busca !== '' || $status !== '') ? 'Nenhum objeto encontrado com esses filtros.' : 'Nenhum objeto cadastrado ainda.' ?>
</div>
<?php else: ?>
<div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3">
    <?php foreach ($objetos as $o): ?>
    <div class="col"><div class="card item-card h-100"><a class="item-photo" href="<?= site_url('objeto/' . $o['id']) ?>" aria-label="Ver <?= esc($o['titulo'], 'attr') ?>">
        <?php if (! empty($o['foto_tipo'])): ?>
        <img src="<?= site_url('objeto/foto/' . $o['id']) ?>" alt="<?= esc($o['titulo'], 'attr') ?>">
        <?php else: ?>
        <span class="photo-placeholder"><i class="bi bi-image"></i></span>
        <?php endif ?>
    </a><div class="card-body d-flex flex-column">
        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
            <h2 class="h5 card-title mb-0"><?= esc($o['titulo']) ?></h2>
            <?= view('objetos/_status', ['status' => $o['status']]) ?>
        </div>
        <p class="card-text text-body-secondary small flex-grow-1 clamp-3"><?= $o['descricao'] ? esc($o['descricao']) : 'Sem descrição.' ?></p>
        <ul class="list-unstyled small mb-3">
            <li><i class="bi bi-geo-alt me-1"></i><?= esc($o['local_encontrado']) ?></li>
            <li><i class="bi bi-calendar-event me-1"></i><?= date('d/m/Y', strtotime($o['data_encontro'])) ?></li>
        </ul>
        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-sm btn-outline-primary" href="<?= site_url('objeto/' . $o['id']) ?>">Ver</a>
            <a class="btn btn-sm btn-outline-secondary" href="<?= site_url('objeto/' . $o['id'] . '/editar') ?>">Editar</a>
            <?= view('objetos/_acoes', ['o' => $o, 'tamanho' => 'btn-sm']) ?>
        </div>
    </div></div></div>
    <?php endforeach ?>
</div>
<?php endif ?>
<?= $this->endSection() ?>
