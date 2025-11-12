<?php
// Configurações do Sistema
// Suporta Supabase e MySQL local (fallback automático)

// Supabase
define('SUPABASE_URL', 'https://tmaanyawmmmyziqtnwdz.supabase.co');
define('SUPABASE_KEY', 'sua_chave_supabase_aqui');
define('SUPABASE_REST_URL', SUPABASE_URL . '/rest/v1');

// MySQL Local (fallback)
// CONFIGURE ESTAS CREDENCIAIS COM OS DADOS DO 000WEBHOST
define('MYSQL_HOST', 'localhost');  // Geralmente 'localhost' no 000webhost
define('MYSQL_USER', 'seu_usuario_mysql');  // ← ALTERE: Usuário MySQL do 000webhost
define('MYSQL_PASS', 'sua_senha_mysql');    // ← ALTERE: Senha MySQL do 000webhost
define('MYSQL_DB', 'seu_banco_mysql');      // ← ALTERE: Nome do banco MySQL

session_start();
$conexaoMySQL = null;

// ... resto do código permanece igual

