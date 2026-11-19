<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($title ?? 'Achey - Achados e Perdidos') ?></title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <!-- MENU PRINCIPAL -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">

            <a class="navbar-brand fw-bold" href="<?= site_url('/') ?>">
                Achey
            </a>

            <div class="navbar-nav ms-auto">

                <a class="nav-link text-white"
                   href="<?= site_url('/') ?>">
                    Início
                </a>

                <a class="nav-link text-white"
                   href="<?= site_url('novo') ?>">
                    Cadastrar objeto
                </a>

            </div>

        </div>
    </nav>

    <!-- CONTEÚDO DAS PÁGINAS -->
    <main class="container py-4">

        <?= $this->renderSection('content') ?>

    </main>

    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
