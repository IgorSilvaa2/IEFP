<?php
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
    <h1>Forum dos Programadores - IS</h1>
    <h2>Editar Perfil</h2>

    <?php

    include 'includes/liga_bd.php';

    // Receber os dados do formulário
    $id = (int) $_SESSION['id'];
    $nick = trim($_POST['nick'] ?? '');
    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $data_nasc = $_POST['data_nasc'] ?? '';
    $pass = $_POST['pass'] ?? '';
    $foto = $_POST['foto'] ?? '';

    // Validar os campos obrigatórios
    if (
        $nick === '' || $nome === '' || $email === '' ||
        $data_nasc === ''
    ) {

        echo "<h4>Preencha os campos obrigatórios!</h4>";

        // Impedir a utilização indevida do nickname admin
    } elseif (
        strcasecmp($nick, "admin") == 0 &&
        $_SESSION['nick'] !== 'admin'
    ) {

        echo "<h4>Este nickname está reservado!</h4>";

        // Impedir que o administrador perca o seu acesso
    } elseif (
        $_SESSION['nick'] === 'admin' &&
        $nick !== 'admin'
    ) {

        echo "<h4>O nickname do administrador não pode ser alterado!</h4>";

    } else {

        // Proteger a nova password, caso seja preenchida
        $pass = $pass === '' ? null : password_hash($pass, PASSWORD_DEFAULT);

        // Preparar a instrução SQL
        $sql = "UPDATE t_user SET
        nick = ?,
        nome = ?,
        email = ?,
        data_nasc = ?,
        pass = COALESCE(?, pass),
        foto = ?
        WHERE id = ?";

        try {

            $stmt = mysqli_prepare($ligacao, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "ssssssi",
                $nick,
                $nome,
                $email,
                $data_nasc,
                $pass,
                $foto,
                $id
            );

            if (mysqli_stmt_execute($stmt)) {

                // Atualizar o nickname da sessão
                $_SESSION['nick'] = $nick;

                echo "<h4>Registo editado com sucesso!</h4>";

            } else {

                echo "<h4>Erro ao editar o registo!</h4>";

            }

            mysqli_stmt_close($stmt);

        } catch (mysqli_sql_exception $e) {

            echo "<h4>Não foi possível editar o perfil!</h4>";

        }
    }

    mysqli_close($ligacao);

    ?>

    <br><br>

    <a href="login2.php">Voltar ao Menu</a>

</body>

</html>