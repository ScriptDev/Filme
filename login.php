<?php
require_once 'config.php';
require_once 'includes/funcoes.php';

if (verificarLogin()) {
    header('Location: index.php');
    exit;
}

include 'views/login.php';

