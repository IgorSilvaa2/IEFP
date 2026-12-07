<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar se existe uma sessão válida
if (!isset($_SESSION['id']) || !isset($_SESSION['nick'])) {
    header('Location: erro_acesso.html');
    exit;
}

// Ligação à base de dados
require __DIR__ . '/liga_bd.php';

// Identificar o utilizador
$id = (int) $_SESSION['id'];

// Verificar o estado atual do utilizador
$sql = "SELECT nick, apagado FROM t_user WHERE id = ?";

$stmt = mysqli_prepare($ligacao, $sql);

mysqli_stmt_bind_param($stmt, "i", $id);

mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);

$utilizadorSessao = mysqli_fetch_assoc($resultado);

mysqli_stmt_close($stmt);
mysqli_close($ligacao);

// Impedir o acesso a utilizadores bloqueados ou inexistentes
if (!$utilizadorSessao || $utilizadorSessao['apagado'] != 0) {

    $_SESSION = array();

    session_destroy();

    header('Location: erro_acesso.html');
    exit;
}

// Atualizar o nickname da sessão
$_SESSION['nick'] = $utilizadorSessao['nick'];