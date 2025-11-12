<?php 
require_once __DIR__ . '/../includes/funcoes.php';
$titulo = 'Filmes - Sistema de Avaliação';
$mostrarHeader = true;
include __DIR__ . '/componentes/header.php';

$paginaAtual = 'index';
include __DIR__ . '/componentes/menu.php';
?>

<main>
    <div class="filtros">
        <div class="filtro-grupo">
            <label for="filtroGenero">Filtrar por Gênero:</label>
            <select id="filtroGenero">
                <option value="todos">Todos</option>
                <option value="Ação">Ação</option>
                <option value="Aventura">Aventura</option>
                <option value="Comédia">Comédia</option>
                <option value="Drama">Drama</option>
                <option value="Ficção Científica">Ficção Científica</option>
                <option value="Terror">Terror</option>
                <option value="Romance">Romance</option>
                <option value="Animação">Animação</option>
                <option value="Documentário">Documentário</option>
            </select>
        </div>
        
        <div class="filtro-grupo">
            <label for="ordenarPor">Ordenar por:</label>
            <select id="ordenarPor">
                <option value="data_cadastro">Data de Cadastro</option>
                <option value="nota">Nota</option>
                <option value="titulo">Título</option>
            </select>
        </div>
        
        <div class="filtro-grupo">
            <label for="ordem">Ordem:</label>
            <select id="ordem">
                <option value="desc">Decrescente</option>
                <option value="asc">Crescente</option>
            </select>
        </div>
    </div>
    
    <div id="mensagem" class="mensagem"></div>
    
    <div id="listaFilmes" class="lista-filmes">
        <p>Carregando filmes...</p>
    </div>
</main>

<?php include __DIR__ . '/componentes/footer.php'; ?>

