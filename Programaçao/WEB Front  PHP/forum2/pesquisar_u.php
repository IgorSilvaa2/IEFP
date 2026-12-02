<?
include 'includes/valida_admin.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Forum dos Programadores - IS</title>
    <script src="validacao.js" defer></script>
</head>

<body>
    <h1>Forum dos Programadores - IS</h1>
    <hr>
    <form action="pesquisar_u2.php" method="POST">
        <select name="campo">
            <option value="nick">Nick</option>
            <option value="nome">Nome</option>
            <option value="email">Email</option>
            <option value="data_nasc">Data de Nascimento</option>
        </select>
        Valor: <input type="text" name="valor" size="80" maxlength="100" required> <br><br>
        <input type="submit" value="pesquisar">
        <input type="button" value="Voltar ao Menu" onclick="window.location.href='login2.php';">
    </form>

</body>

</html>