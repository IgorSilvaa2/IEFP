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
    <h2>Inserir Post</h2>

    <?php

    include 'includes/liga_bd.php';

    // Receber os dados do formulário
    $tema = trim($_POST['tema'] ?? '');
    $titulo = trim($_POST['titulo'] ?? '');
    $texto = trim($_POST['texto'] ?? '');
    $foto = $_POST['foto'] ?? '';

    // Identificar o utilizador através da sessão
    $id_user = (int) $_SESSION['id'];

    // Validar os campos obrigatórios
    if ($tema === '' || $titulo === '' || $texto === '') {

        echo "<h4>Preencha os campos obrigatórios!</h4>";

    } else {

        // Preparar a instrução SQL
        $sql = "INSERT INTO t_post
                (tema, titulo, texto, foto, id_user)
                VALUES (?, ?, ?, ?, ?)";

        try {

            $stmt = mysqli_prepare($ligacao, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "ssssi",
                $tema,
                $titulo,
                $texto,
                $foto,
                $id_user
            );

            if (mysqli_stmt_execute($stmt)) {

                echo "<h4>Post colocado com sucesso!</h4>";

            } else {

                echo "<h4>Ocorreu um erro!</h4>";

            }

            mysqli_stmt_close($stmt);

        } catch (mysqli_sql_exception $e) {

            echo "<h4>Não foi possível inserir o post!</h4>";

        }
    }

    mysqli_close($ligacao);

    ?>

    <br><br>

    <a href="login2.php">Voltar ao Menu</a>

</body>

</html>