<?php
// ESTUDO | Autenticação
// Recebe nick e pass, procura a conta e verifica o hash. Só cria a sessão após validar a password e o estado apagado.
session_start();

// ESTUDO: Carrega o ficheiro que cria a variável $ligacao para esta página.
include 'includes/liga_bd.php';

// Receber os dados do formulário
$user = $_POST['nick'] ?? '';
$pass = $_POST['pass'] ?? '';

// Procurar o utilizador na base de dados
$sql = "SELECT * FROM t_user WHERE nick = ?";

// ESTUDO: O SQL contém marcadores ?. O prepare separa a instrução dos valores.
$stmt = mysqli_prepare($ligacao, $sql);
// ESTUDO: Liga os valores aos ? pela ordem do SQL: s = texto; i = inteiro.
mysqli_stmt_bind_param($stmt, "s", $user);
mysqli_stmt_execute($stmt);

// ESTUDO: Obtém o conjunto de linhas devolvido por um SELECT preparado.
$resultado = mysqli_stmt_get_result($stmt);
// ESTUDO: Lê uma linha como array associativo: por exemplo, $linha['nick'].
$linha = mysqli_fetch_assoc($resultado);

// Verificar a password protegida por hash
$senhaCorreta = false;

if ($linha !== null && $pass !== '') {
    // ESTUDO: Compara a password escrita com o hash guardado; devolve true ou false.
    $senhaCorreta = password_verify($pass, $linha['pass']);
}

// Verificar os dados do utilizador
if (!$senhaCorreta) {
    $erro = "Dados inválidos!";
}

// Verificar se o utilizador está bloqueado
elseif ($linha['apagado'] != 0) {
    $erro = "Este utilizador está bloqueado!";
}

// Iniciar sessão
else {
    // ESTUDO: Gera um novo ID de sessão depois de autenticar para reduzir fixação de sessão.
    session_regenerate_id(true);

    // ESTUDO: Guarda a identidade autenticada no servidor para as próximas páginas.
    $_SESSION['id'] = $linha['id'];
    $_SESSION['nick'] = $linha['nick'];

    mysqli_stmt_close($stmt);
    // ESTUDO: Fecha a ligação quando já não há consultas a executar neste ficheiro.
    mysqli_close($ligacao);

    // ESTUDO: Envia um redirecionamento HTTP; exit impede que o restante código continue.
    header('Location: login2.php');
    exit;
}

mysqli_stmt_close($stmt);
mysqli_close($ligacao);
?>

<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Forum dos Programadores - IS</title>
</head>
<body>
    <h1>Bem-Vindo ao Forum - IS</h1>
    <h2>Login</h2>

    <h4><?php echo $erro; ?></h4>
    <a href="index.html">Volte a tentar</a>
</body>
</html>