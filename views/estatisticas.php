<?php 
require_once __DIR__ . '/../includes/funcoes.php';
$titulo = 'Estatísticas - Sistema de Avaliação';
$mostrarHeader = true;
include __DIR__ . '/componentes/header.php';

$paginaAtual = 'estatisticas';
include __DIR__ . '/componentes/menu.php';
?>

<main>
    <h2>Estatísticas do Sistema</h2>
    
    <div id="mensagem" class="mensagem"></div>
    
    <div id="estatisticas" class="estatisticas">
        <div class="estatistica-card">
            <h3>Total de Filmes</h3>
            <p class="numero-grande" id="totalFilmes">-</p>
        </div>
        
        <div class="estatistica-card">
            <h3>Média de Notas</h3>
            <p class="numero-grande" id="mediaNotas">-</p>
            <div class="estrelas-media" id="estrelasMedia"></div>
        </div>
    </div>
    
    <div class="generos-container">
        <h3>Filmes por Gênero</h3>
        <div id="listaGeneros" class="lista-generos">
            <p>Carregando...</p>
        </div>
    </div>
</main>

<?php include __DIR__ . '/componentes/footer.php'; ?>

