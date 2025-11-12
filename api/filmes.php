<?php
require_once '../config.php';

header('Content-Type: application/json');
requererLogin();

$acao = $_POST['acao'] ?? $_GET['acao'] ?? '';
$usuarioId = obterUsuarioId();

if ($acao === 'listar') {
    $genero = $_GET['genero'] ?? '';
    $ordenar = $_GET['ordenar'] ?? 'data_cadastro';
    $ordem = $_GET['ordem'] ?? 'desc';
    
    $filtros = [
        'select' => 'id,titulo,genero,nota,data_cadastro,usuario_id',
        'order' => $ordenar . '.' . $ordem
    ];
    
    // Filtrar por gênero se especificado
    if (!empty($genero) && $genero !== 'todos') {
        $filtros['genero'] = 'eq.' . $genero;
    }
    
    $resposta = executarQuery('filmes', 'GET', null, $filtros);
    
    if ($resposta['codigo'] === 200) {
        echo json_encode([
            'sucesso' => true,
            'filmes' => $resposta['dados'] ?? []
        ]);
    } else {
        echo json_encode([
            'sucesso' => false,
            'mensagem' => 'Erro ao buscar filmes!',
            'filmes' => []
        ]);
    }
    
} elseif ($acao === 'cadastrar') {
    $titulo = trim($_POST['titulo'] ?? '');
    $genero = trim($_POST['genero'] ?? '');
    $nota = intval($_POST['nota'] ?? 0);
    
    // Validação server-side
    $erros = [];
    
    if (empty($titulo)) {
        $erros[] = 'Título é obrigatório!';
    }
    
    if (empty($genero)) {
        $erros[] = 'Gênero é obrigatório!';
    }
    
    if ($nota < 1 || $nota > 5) {
        $erros[] = 'Nota deve ser entre 1 e 5 estrelas!';
    }
    
    if (!empty($erros)) {
        echo json_encode([
            'sucesso' => false,
            'mensagem' => implode(' ', $erros)
        ]);
        exit;
    }
    
    $dadosFilme = [
        'titulo' => $titulo,
        'genero' => $genero,
        'nota' => $nota,
        'usuario_id' => $usuarioId,
        'data_cadastro' => date('Y-m-d H:i:s')
    ];
    
    $resposta = executarQuery('filmes', 'POST', $dadosFilme);
    
    if ($resposta['codigo'] === 201 || $resposta['codigo'] === 200) {
        echo json_encode([
            'sucesso' => true,
            'mensagem' => 'Filme cadastrado com sucesso!',
            'filme' => $resposta['dados'][0] ?? $dadosFilme
        ]);
    } else {
        echo json_encode([
            'sucesso' => false,
            'mensagem' => 'Erro ao cadastrar filme!'
        ]);
    }
    
} elseif ($acao === 'excluir') {
    $filmeId = intval($_POST['id'] ?? 0);
    
    if ($filmeId <= 0) {
        echo json_encode([
            'sucesso' => false,
            'mensagem' => 'ID do filme inválido!'
        ]);
        exit;
    }
    
    $resposta = executarQuery('filmes', 'DELETE', null, [
        'id' => 'eq.' . $filmeId,
        'usuario_id' => 'eq.' . $usuarioId
    ]);
    
    if ($resposta['codigo'] === 200 || $resposta['codigo'] === 204) {
        echo json_encode([
            'sucesso' => true,
            'mensagem' => 'Filme excluído com sucesso!'
        ]);
    } else {
        echo json_encode([
            'sucesso' => false,
            'mensagem' => 'Erro ao excluir filme!'
        ]);
    }
    
} elseif ($acao === 'estatisticas') {
    // Buscar todos os filmes
    $resposta = executarQuery('filmes', 'GET', null, []);
    
    if ($resposta['codigo'] === 200 && !empty($resposta['dados'])) {
        $notas = array_column($resposta['dados'], 'nota');
        $total = count($notas);
        $media = $total > 0 ? round(array_sum($notas) / $total, 2) : 0;
        
        // Contar por gênero
        $respostaGeneros = executarQuery('filmes', 'GET', null, []);
        
        $generos = [];
        if ($respostaGeneros['codigo'] === 200) {
            foreach ($respostaGeneros['dados'] as $filme) {
                $gen = $filme['genero'];
                $generos[$gen] = ($generos[$gen] ?? 0) + 1;
            }
        }
        
        echo json_encode([
            'sucesso' => true,
            'total_filmes' => $total,
            'media_notas' => $media,
            'generos' => $generos
        ]);
    } else {
        echo json_encode([
            'sucesso' => true,
            'total_filmes' => 0,
            'media_notas' => 0,
            'generos' => []
        ]);
    }
    
} else {
    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Ação inválida!'
    ]);
}
?>

