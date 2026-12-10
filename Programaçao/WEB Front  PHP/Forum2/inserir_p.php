<?php
// ESTUDO | Formulário de publicação
// Envia tema, titulo, texto e foto a inserir_p2.php. O autor será determinado no servidor pela sessão.
// ESTUDO: Verifica a sessão no servidor antes de mostrar ou modificar dados privados.
include 'includes/valida.php';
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
    <h1>Inserir Posts - IS</h1>

    <form action="inserir_p2.php" method="post" name="f1">

        Tema:
        <input type="text" size="20" maxlength="20" name="tema" required>

        Título:
        <input type="text" size="50" maxlength="50" name="titulo" required>

        Texto:
        <textarea cols="80" rows="4" name="texto" maxlength="300" required></textarea>

        Foto (URL):
        <textarea cols="80" rows="4" name="foto" maxlength="300"></textarea>

        <br><br>

        <input type="submit" value="Colocar Post">
        <input type="reset" value="Limpar">
        <input type="button" value="Voltar" onclick="window.open('login2.php', '_self');">

    </form>

</body>

</html>