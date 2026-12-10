<?php
// ESTUDO | Menu após autenticação
// A validação vem antes do HTML. Os botões administrativos aparecem apenas quando o nick da sessão é admin; a proteção real está nas páginas de destino.
// ESTUDO: Verifica a sessão no servidor antes de mostrar ou modificar dados privados.
require 'includes/valida.php';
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
    <h2>Bem-vindo <?php echo htmlspecialchars((string) $_SESSION['nick'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></h2>
    <br>
    <input type="button" value="Editar Perfil" onclick="window.location.href='editarperfil.php';">
    <input type="button" value="Inserir Post/notícia" onclick="window.location.href='inserir_p.php';">
    <input type="button" value="Listar Posts/notícias" onclick="window.location.href='listar_p.php?tema=Todos';">
    <input type="button" value="Meus Posts/notícias" onclick="window.location.href='meus_p.php';">
    <input type="button" value="Minhas Respostas" onclick="window.location.href='minhas_r.php';">
    <input type="button" value="Terminar sessão" onclick="window.location.href='logout.php';">

    <?php if ($_SESSION['nick'] === 'admin') { ?>
        <br>
        <h2>Área de Administração</h2><br>
        <input type="button" value="Gerir Utilizadores" onclick="window.location.href='gerir_u.php';">
        <input type="button" value="Pesquisar Utilizadores" onclick="window.location.href='pesquisar_u.php';">
        <input type="button" value="Gerir Posts/Notícias" onclick="window.location.href='gerir_p.php';">
        <input type="button" value="Gerir Respostas" onclick="window.location.href='gerir_r.php';">
    <?php } ?>
    <br><br>
    <input type="button" value="Sair" onclick="window.location.href='logout.php';">
</body>

</html>