<?php
// ESTUDO | Terminar sessão
// Limpa as variáveis e destrói a sessão no servidor. O HTML seguinte apresenta a confirmação e o caminho de volta.
session_start();

// Limpar as variáveis de sessão
$_SESSION = array();

// Terminar a sessão
session_destroy();
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta http-equiv="refresh" content="3;url=index.html">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Forum dos Programadores - IS</title>
</head>
<body>
    <h1>Forum dos Programadores - IS</h1>
    <h2>Terminar Sessão</h2>

    <h2>Sessão terminada com sucesso!</h2>
    <br><br>

    <input type="button" value="Sair"
        onclick="window.open('index.html', '_self');">
</body>
</html>