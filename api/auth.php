<?php
require_once '../config.php';

header('Content-Type: application/json');

$acao = $_POST['acao'] ?? $_GET['acao'] ?? '';

if ($acao === 'login') {
    $usuario = $_POST['usuario'] ?? '';
    $senha = $_POST['senha'] ?? '';
    
    // Validação server-side
    if (empty($usuario) || empty($senha)) {
        echo json_encode([
            'sucesso' => false,
            'mensagem' => 'Usuário e senha são obrigatórios!'
        ]);
        exit;
    }
    
    // Buscar usuário (tenta Supabase, depois MySQL)
    $resposta = executarQuery('usuarios', 'GET', null, [
        'usuario' => 'eq.' . $usuario
    ]);
    
    if ($resposta['codigo'] === 200 && !empty($resposta['dados'])) {
        $usuarioEncontrado = $resposta['dados'][0];
        
        // Verificar senha (em produção, usar password_verify com hash)
        if ($usuarioEncontrado['senha'] === $senha) {
            $_SESSION['usuario_logado'] = true;
            $_SESSION['usuario_id'] = $usuarioEncontrado['id'];
            $_SESSION['usuario_nome'] = $usuarioEncontrado['nome'] ?? $usuarioEncontrado['usuario'];
            
            echo json_encode([
                'sucesso' => true,
                'mensagem' => 'Login realizado com sucesso!'
            ]);
        } else {
            echo json_encode([
                'sucesso' => false,
                'mensagem' => 'Senha incorreta!'
            ]);
        }
    } else {
        echo json_encode([
            'sucesso' => false,
            'mensagem' => 'Usuário não encontrado!'
        ]);
    }
    
} elseif ($acao === 'logout') {
    session_destroy();
    echo json_encode([
        'sucesso' => true,
        'mensagem' => 'Logout realizado com sucesso!'
    ]);
    
} elseif ($acao === 'verificar') {
    echo json_encode([
        'logado' => verificarLogin(),
        'usuario_nome' => obterUsuarioNome()
    ]);
    
} else {
    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Ação inválida!'
    ]);
}
?>

