<?php 
require_once __DIR__ . '/../includes/funcoes.php';
$titulo = 'Cadastrar Filme - Sistema de Avaliação';
$mostrarHeader = true;
include __DIR__ . '/componentes/header.php';

$paginaAtual = 'cadastro';
include __DIR__ . '/componentes/menu.php';
?>

<main>
    <h2>Cadastrar Novo Filme</h2>
    
    <form id="formCadastro" class="form-cadastro">
        <div class="form-group">
            <label for="titulo">Título do Filme: <span class="obrigatorio">*</span></label>
            <input type="text" id="titulo" name="titulo" required maxlength="200">
            <span class="erro" id="erroTitulo"></span>
        </div>
        
        <div class="form-group">
            <label for="genero">Gênero: <span class="obrigatorio">*</span></label>
            <select id="genero" name="genero" required>
                <option value="">Selecione um gênero</option>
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
            <span class="erro" id="erroGenero"></span>
        </div>
        
        <div class="form-group">
            <label>Avaliação (Estrelas): <span class="obrigatorio">*</span></label>
            <div class="avaliacao-estrelas">
                <input type="radio" id="estrela5" name="nota" value="5" required>
                <label for="estrela5" class="estrela">⭐</label>
                
                <input type="radio" id="estrela4" name="nota" value="4" required>
                <label for="estrela4" class="estrela">⭐</label>
                
                <input type="radio" id="estrela3" name="nota" value="3" required>
                <label for="estrela3" class="estrela">⭐</label>
                
                <input type="radio" id="estrela2" name="nota" value="2" required>
                <label for="estrela2" class="estrela">⭐</label>
                
                <input type="radio" id="estrela1" name="nota" value="1" required>
                <label for="estrela1" class="estrela">⭐</label>
            </div>
            <div class="texto-avaliacao">
                <span id="textoNota">Selecione uma nota</span>
            </div>
            <span class="erro" id="erroNota"></span>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Cadastrar Filme</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </div>
        
        <div id="mensagem" class="mensagem"></div>
    </form>
</main>

<?php include __DIR__ . '/componentes/footer.php'; ?>

