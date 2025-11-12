<?php 
require_once __DIR__ . '/../includes/funcoes.php';
$titulo = 'Login - Sistema de Avaliação de Filmes';
$mostrarHeader = false;
include __DIR__ . '/componentes/header.php';
?>

<div class="login-box">
    <h1>🎬 Sistema de Avaliação de Filmes</h1>
    <h2>Login</h2>
    
    <form id="formLogin">
        <div class="form-group">
            <label for="usuario">Usuário:</label>
            <input type="text" id="usuario" name="usuario" required>
        </div>
        
        <div class="form-group">
            <label for="senha">Senha:</label>
            <input type="password" id="senha" name="senha" required>
        </div>
        
        <button type="submit" class="btn btn-primary">Entrar</button>
        
        <div id="mensagem" class="mensagem"></div>
    </form>
</div>

<?php include __DIR__ . '/componentes/footer.php'; ?>

