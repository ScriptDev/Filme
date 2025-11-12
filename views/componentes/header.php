<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo escapar($titulo ?? 'Sistema de Avaliação de Filmes'); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <?php if (isset($mostrarHeader) && $mostrarHeader): ?>
        <header>
            <h1>🎬 Sistema de Avaliação de Filmes</h1>
            <div class="usuario-info">
                <span>Olá, <?php echo escapar(obterUsuarioNome()); ?>!</span>
                <button id="btnLogout" class="btn btn-secondary">Sair</button>
            </div>
        </header>
        <?php endif; ?>

