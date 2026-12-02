<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($titulo ?? 'Achey') ?> · Achey</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Jaro&display=swap" rel="stylesheet">
    <link href="<?= base_url('assets/css/achey.css') ?>" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100 bg-white">
<?php $p = $pagina ?? ''; $m = $modo ?? ''; ?>
<nav class="navbar navbar-expand-md navbar-light bg-white sticky-top border-bottom">
    <div class="container">
        <a class="navbar-brand fw-bold d-inline-flex align-items-center gap-2" href="<?= site_url() ?>" aria-label="Achey, página inicial">
            <span class="brand-wordmark">Achey</span>
            <svg class="brand-search" viewBox="0 0 64 64" aria-hidden="true">
                <circle cx="27" cy="25" r="20" fill="none" stroke="currentColor" stroke-width="7"></circle>
                <path d="M22 18c5-4 12-1 14 5" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round"></path>
                <path d="m42 40 17 17" fill="none" stroke="currentColor" stroke-width="8" stroke-linecap="round"></path>
            </svg>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Abrir menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link<?= $p === 'lista' ? ' active' : '' ?>" href="<?= site_url() ?>">Objetos</a></li>
                <li class="nav-item"><a class="nav-link<?= ($p === 'form' && $m === 'criar') ? ' active' : '' ?>" href="<?= site_url('cadastrar') ?>">Cadastrar objeto</a></li>
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4 flex-grow-1">
    <?= $this->renderSection('content') ?>
</main>

<footer class="text-center text-body-secondary small py-3 border-top bg-body">Achey · Achados e Perdidos</footer>

<div class="toast-container position-fixed bottom-0 end-0 p-3">
<?php foreach (['sucesso' => 'success', 'erro' => 'danger'] as $chave => $cor): ?>
    <?php if (session()->getFlashdata($chave)): ?>
    <div class="toast show align-items-center text-bg-<?= $cor ?> border-0" role="alert" data-bs-delay="4000">
        <div class="d-flex">
            <div class="toast-body"><?= esc(session()->getFlashdata($chave)) ?></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Fechar"></button>
        </div>
    </div>
    <?php endif ?>
<?php endforeach ?>
</div>

<div class="modal fade" id="modal-excluir" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
        <div class="modal-header">
            <h2 class="modal-title h5">Excluir objeto</h2>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
        </div>
        <div class="modal-body">Tem certeza que deseja excluir <strong id="excluir-titulo"></strong>? Essa ação não pode ser desfeita.</div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
            <form id="form-excluir" method="post" class="m-0">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-danger">Excluir</button>
            </form>
        </div>
    </div></div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Esconde os avisos depois de alguns segundos e preenche o modal de exclusão
document.querySelectorAll('.toast.show').forEach(t => bootstrap.Toast.getOrCreateInstance(t).show());
document.getElementById('modal-excluir').addEventListener('show.bs.modal', ev => {
    const botao = ev.relatedTarget;
    document.getElementById('excluir-titulo').textContent = botao.dataset.titulo;
    document.getElementById('form-excluir').action = botao.dataset.acao;
});
// Validação no navegador antes de enviar (o servidor valida de novo)
document.querySelectorAll('form.needs-validation').forEach(f => f.addEventListener('submit', ev => {
    if (!f.checkValidity()) { ev.preventDefault(); ev.stopPropagation(); }
    f.classList.add('was-validated');
}));
</script>
</body>
</html>
