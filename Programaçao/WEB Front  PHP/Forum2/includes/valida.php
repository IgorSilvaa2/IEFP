<?php
// ESTUDO | Proteção das páginas privadas
// Confirma a sessão, consulta a conta atual e recusa utilizadores bloqueados ou inexistentes. Fecha a ligação de validação; a página abre outra se precisar.

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar se existe uma sessão válida
if (!isset($_SESSION['id']) || !isset($_SESSION['nick'])) {
    // ESTUDO: Envia um redirecionamento HTTP; exit impede que o restante código continue.
    header('Location: erro_acesso.html');
    exit;
}

// Ligação à base de dados
// ESTUDO: Carrega o ficheiro que cria a variável $ligacao para esta página.
require __DIR__ . '/liga_bd.php';

// Identificar o utilizador
// ESTUDO: Usa a identidade autenticada, em vez de confiar num ID vindo do formulário.
$id = (int) $_SESSION['id'];

// Verificar o estado atual do utilizador
$sql = "SELECT nick, apagado FROM t_user WHERE id = ?";

// ESTUDO: O SQL contém marcadores ?. O prepare separa a instrução dos valores.
$stmt = mysqli_prepare($ligacao, $sql);

// ESTUDO: Liga os valores aos ? pela ordem do SQL: s = texto; i = inteiro.
mysqli_stmt_bind_param($stmt, "i", $id);

mysqli_stmt_execute($stmt);

// ESTUDO: Obtém o conjunto de linhas devolvido por um SELECT preparado.
$resultado = mysqli_stmt_get_result($stmt);

$utilizadorSessao = mysqli_fetch_assoc($resultado);

mysqli_stmt_close($stmt);
// ESTUDO: Fecha a ligação quando já não há consultas a executar neste ficheiro.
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