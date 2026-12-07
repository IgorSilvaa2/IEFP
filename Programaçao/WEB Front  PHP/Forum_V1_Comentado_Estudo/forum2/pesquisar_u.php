<?php
// ESTUDO | Formulário de pesquisa administrativa
// O select envia campo e o input envia valor para pesquisar_u2.php.
// ESTUDO: A autorização administrativa precisa de ocorrer antes de enviar HTML ao navegador.
require 'includes/valida_admin.php';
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
    <h1>Forum dos Programadores - IS</h1>
    <h2>Pesquisar Utilizadores</h2>
    <hr>
    <form action="pesquisar_u2.php" method="POST">
        <label for="campo">Campo:</label>
        <select name="campo" id="campo" required>
            <option value="nick">Nick</option>
            <option value="nome">Nome</option>
            <option value="email">Email</option>
            <option value="data_nasc">Data de Nascimento</option>
        </select>
        <label for="valor">Valor:</label>
        <input type="text" name="valor" id="valor" size="80" maxlength="100" required>
        <br><br>
        <input type="submit" value="Pesquisar">
        <input type="button" value="Voltar ao Menu" onclick="window.location.href='login2.php';">
    </form>
</body>

</html>