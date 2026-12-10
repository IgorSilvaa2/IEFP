<?php
// ESTUDO | Autorização administrativa
// Reutiliza valida.php e exige o nickname admin. O menu escondido sozinho não seria uma proteção.

// Validar a sessão do utilizador
// ESTUDO: Verifica a sessão no servidor antes de mostrar ou modificar dados privados.
require_once __DIR__ . '/valida.php';

// Verificar se o utilizador é administrador
if ($_SESSION['nick'] !== 'admin') {

    // ESTUDO: Envia um redirecionamento HTTP; exit impede que o restante código continue.
    header('Location: erro_acesso.html');
    exit;
}