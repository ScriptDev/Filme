<nav class="menu">
    <a href="index.php" class="menu-item <?php echo menuAtivo($paginaAtual ?? '', 'index'); ?>">Listagem</a>
    <a href="cadastro.php" class="menu-item <?php echo menuAtivo($paginaAtual ?? '', 'cadastro'); ?>">Cadastrar Filme</a>
    <a href="estatisticas.php" class="menu-item <?php echo menuAtivo($paginaAtual ?? '', 'estatisticas'); ?>">Estatísticas</a>
</nav>

