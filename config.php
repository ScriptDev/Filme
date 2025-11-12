<?php
// Configurações do Sistema
// Suporta Supabase e MySQL local (fallback automático)

// Supabase
define('SUPABASE_URL', 'https://tmaanyawmmmyziqtnwdz.supabase.co');
define('SUPABASE_KEY', 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6InRtYWFueWF3bW1teXppcXRud2R6Iiwicm9sZSI6ImFub24iLCJpYXQiOjE3NjI5NDU5MTAsImV4cCI6MjA3ODUyMTkxMH0.iXYzSa1sMPb2oC3ZW7EUbIxMQDbkxBjIRTC0jYnm5RM');
define('SUPABASE_REST_URL', SUPABASE_URL . '/rest/v1');

// MySQL Local (fallback)
define('MYSQL_HOST', 'localhost');
define('MYSQL_USER', 'root');
define('MYSQL_PASS', '');
define('MYSQL_DB', 'avaliacao_filmes');

session_start();
$conexaoMySQL = null;

/**
 * Conectar ao MySQL local
 */
function conectarMySQL() {
    global $conexaoMySQL;
    
    if ($conexaoMySQL !== null) {
        return $conexaoMySQL;
    }
    
    try {
        $conexaoMySQL = new mysqli(MYSQL_HOST, MYSQL_USER, MYSQL_PASS, MYSQL_DB);
        
        if ($conexaoMySQL->connect_error) {
            return null;
        }
        
        $conexaoMySQL->set_charset("utf8");
        return $conexaoMySQL;
    } catch (Exception $e) {
        return null;
    }
}

/**
 * Verificar se MySQL está disponível
 */
function mysqlDisponivel() {
    $conn = conectarMySQL();
    return $conn !== null;
}

/**
 * Função para fazer requisições ao Supabase
 */
function fazerRequisicaoSupabase($tabela, $metodo = 'GET', $dados = null, $filtros = null) {
    $url = SUPABASE_REST_URL . '/' . $tabela;
    
    // Adicionar filtros à URL se existirem
    if ($filtros) {
        $url .= '?' . http_build_query($filtros);
    }
    
    $ch = curl_init($url);
    
    $headers = [
        'apikey: ' . SUPABASE_KEY,
        'Authorization: Bearer ' . SUPABASE_KEY,
        'Content-Type: application/json',
        'Prefer: return=representation'
    ];
    
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5); // Timeout de 5 segundos
    
    if ($metodo === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($dados));
    } elseif ($metodo === 'PATCH') {
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PATCH');
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($dados));
    } elseif ($metodo === 'DELETE') {
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
    }
    
    $resposta = curl_exec($ch);
    $codigoHttp = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $erroCurl = curl_error($ch);
    curl_close($ch);
    
    // Se houver erro de conexão, retornar erro
    if ($erroCurl || $codigoHttp === 0) {
        return [
            'codigo' => 0,
            'dados' => null,
            'erro' => true
        ];
    }
    
    return [
        'codigo' => $codigoHttp,
        'dados' => json_decode($resposta, true)
    ];
}

/**
 * Função unificada que tenta Supabase primeiro, depois MySQL
 */
function executarQuery($tabela, $metodo = 'GET', $dados = null, $filtros = null) {
    // Tentar Supabase primeiro
    $resposta = fazerRequisicaoSupabase($tabela, $metodo, $dados, $filtros);
    
    // Se Supabase funcionou, retornar
    if ($resposta['codigo'] > 0 && $resposta['codigo'] < 500 && !isset($resposta['erro'])) {
        return $resposta;
    }
    
    // Se Supabase falhou, tentar MySQL
    if (mysqlDisponivel()) {
        return executarQueryMySQL($tabela, $metodo, $dados, $filtros);
    }
    
    // Se ambos falharam, retornar erro
    return [
        'codigo' => 500,
        'dados' => null,
        'mensagem' => 'Nenhum banco de dados disponível!'
    ];
}

/**
 * Executar query no MySQL local
 */
function executarQueryMySQL($tabela, $metodo = 'GET', $dados = null, $filtros = null) {
    $conn = conectarMySQL();
    if (!$conn) {
        return ['codigo' => 500, 'dados' => null];
    }
    
    try {
        if ($metodo === 'GET') {
            $sql = "SELECT * FROM $tabela WHERE 1=1";
            
            $temOrder = false;
            
            // Aplicar filtros
            if ($filtros) {
                foreach ($filtros as $campo => $valor) {
                    if ($campo === 'select') continue;
                    if ($campo === 'order') {
                        $partes = explode('.', $valor);
                        $campoOrd = $conn->real_escape_string($partes[0] ?? 'id');
                        $direcao = strtoupper($partes[1] ?? 'DESC');
                        if (!in_array($direcao, ['ASC', 'DESC'])) $direcao = 'DESC';
                        $sql .= " ORDER BY $campoOrd $direcao";
                        $temOrder = true;
                        continue;
                    }
                    
                    if (strpos($valor, 'eq.') === 0) {
                        $valorLimpo = $conn->real_escape_string(substr($valor, 3));
                        $sql .= " AND $campo = '$valorLimpo'";
                    }
                }
            }
            
            if (!$temOrder) {
                $sql .= " ORDER BY id DESC";
            }
            
            $resultado = $conn->query($sql);
            $registros = [];
            
            if ($resultado && $resultado->num_rows > 0) {
                while ($row = $resultado->fetch_assoc()) {
                    $registros[] = $row;
                }
            }
            
            return ['codigo' => 200, 'dados' => $registros];
            
        } elseif ($metodo === 'POST') {
            $campos = [];
            $valores = [];
            
            foreach ($dados as $campo => $valor) {
                $campos[] = $conn->real_escape_string($campo);
                $valores[] = "'" . $conn->real_escape_string($valor) . "'";
            }
            
            $sql = "INSERT INTO $tabela (" . implode(', ', $campos) . ") VALUES (" . implode(', ', $valores) . ")";
            
            if ($conn->query($sql)) {
                $id = $conn->insert_id;
                $dados['id'] = $id;
                return ['codigo' => 201, 'dados' => [$dados]];
            } else {
                return ['codigo' => 500, 'dados' => null];
            }
            
        } elseif ($metodo === 'DELETE') {
            $condicoes = [];
            
            if ($filtros) {
                foreach ($filtros as $campo => $valor) {
                    if (strpos($valor, 'eq.') === 0) {
                        $valorLimpo = $conn->real_escape_string(substr($valor, 3));
                        $condicoes[] = "$campo = '$valorLimpo'";
                    }
                }
            }
            
            if (empty($condicoes)) {
                return ['codigo' => 400, 'dados' => null];
            }
            
            $sql = "DELETE FROM $tabela WHERE " . implode(' AND ', $condicoes);
            
            if ($conn->query($sql)) {
                return ['codigo' => 200, 'dados' => null];
            } else {
                return ['codigo' => 500, 'dados' => null];
            }
        }
    } catch (Exception $e) {
        return ['codigo' => 500, 'dados' => null];
    }
    
    return ['codigo' => 400, 'dados' => null];
}

/**
 * Verificar se usuário está logado
 */
function verificarLogin() {
    return isset($_SESSION['usuario_logado']) && $_SESSION['usuario_logado'] === true;
}

/**
 * Redirecionar se não estiver logado
 */
function requererLogin() {
    if (!verificarLogin()) {
        header('Location: login.php');
        exit;
    }
}

/**
 * Obter ID do usuário logado
 */
function obterUsuarioId() {
    return $_SESSION['usuario_id'] ?? null;
}

/**
 * Obter nome do usuário logado
 */
function obterUsuarioNome() {
    return $_SESSION['usuario_nome'] ?? 'Usuário';
}
?>

