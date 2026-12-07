<?php
session_start();

include 'includes/liga_bd.php';

// Receber os dados do formulário
$user = $_POST['nick'] ?? '';
$pass = $_POST['pass'] ?? '';

// Procurar o utilizador na base de dados
$sql = "SELECT * FROM t_user WHERE nick = ?";

$stmt = mysqli_prepare($ligacao, $sql);
mysqli_stmt_bind_param($stmt, "s", $user);
mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);
$linha = mysqli_fetch_assoc($resultado);

// Verificar a password protegida por hash
$senhaCorreta = false;

if ($linha !== null && $pass !== '') {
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
    session_regenerate_id(true);

    $_SESSION['id'] = $linha['id'];
    $_SESSION['nick'] = $linha['nick'];

    mysqli_stmt_close($stmt);
    mysqli_close($ligacao);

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