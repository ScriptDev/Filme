<?php
/**
 * Funções auxiliares do sistema
 */

function escapar($texto) {
    return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
}

function menuAtivo($paginaAtual, $paginaVerificar) {
    return $paginaAtual === $paginaVerificar ? 'active' : '';
}
?>

