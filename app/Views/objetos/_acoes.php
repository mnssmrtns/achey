<?php /** Botões de devolver/excluir. Espera $o (objeto) e $tamanho ('btn-sm' ou ''). */ ?>
<?php if ($o['status'] === 'Pendente'): ?>
<form method="post" action="<?= site_url('objeto/' . $o['id'] . '/devolver') ?>" class="m-0">
    <?= csrf_field() ?>
    <button type="submit" class="btn <?= $tamanho ?> btn-success"><i class="bi bi-check2-circle me-1"></i><?= $tamanho ? 'Devolvido' : 'Marcar como devolvido' ?></button>
</form>
<?php else: ?>
<form method="post" action="<?= site_url('objeto/' . $o['id'] . '/reverter-devolucao') ?>" class="m-0">
    <?= csrf_field() ?>
    <button type="submit" class="btn <?= $tamanho ?> btn-outline-success"><i class="bi bi-arrow-counterclockwise me-1"></i><?= $tamanho ? 'Reverter' : 'Desfazer devolução' ?></button>
</form>
<?php endif ?>
<button type="button" class="btn <?= $tamanho ?> btn-outline-danger ms-auto" data-bs-toggle="modal" data-bs-target="#modal-excluir"
        data-titulo="<?= esc($o['titulo'], 'attr') ?>" data-acao="<?= site_url('objeto/' . $o['id'] . '/excluir') ?>" aria-label="Excluir">
    <i class="bi bi-trash"></i><?= $tamanho ? '' : ' Excluir' ?>
</button>
