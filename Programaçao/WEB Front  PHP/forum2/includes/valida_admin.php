<?php

// Validar a sessão do utilizador
require_once __DIR__ . '/valida.php';

// Verificar se o utilizador é administrador
if ($_SESSION['nick'] !== 'admin') {

    header('Location: erro_acesso.html');
    exit;
}