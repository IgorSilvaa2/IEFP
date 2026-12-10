<?php
// ESTUDO | Guardar resposta
// INSERT ... SELECT insere apenas quando o post existe e está ativo e a conta está ativa. A ordem dos quatro parâmetros segue os ? da consulta.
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
    <h1>Forum dos Programadores - IS</h1>
    <h2>Resposta ao Post</h2>

    <?php

    // ESTUDO: Carrega o ficheiro que cria a variável $ligacao para esta página.
    include 'includes/liga_bd.php';

    // Receber os dados do formulário
    $id_post = (int) ($_POST['id_post'] ?? 0);
    $texto = trim($_POST['texto'] ?? '');
    $foto = trim($_POST['foto'] ?? '');

    // Identificar o autor através da sessão
    // ESTUDO: O autor é obtido da sessão, não de um campo que o utilizador possa modificar.
    $id_user = (int) $_SESSION['id'];

    // Validar os campos obrigatórios
    if ($id_post <= 0 || $texto === '') {

        echo "<h4>Dados inválidos ou incompletos!</h4>";

    } else {

        // Inserir a resposta apenas se o post existir
        // e o utilizador não estiver bloqueado
        $sql = "INSERT INTO t_resp
                (id_post, id_user, texto, foto)
                SELECT t_post.id, t_user.id, ?, ?
                FROM t_post
                INNER JOIN t_user ON t_user.id = ?
                WHERE t_post.id = ?
                AND t_post.apagado = 0
                AND t_user.apagado = 0";

        try {

            // ESTUDO: O SQL contém marcadores ?. O prepare separa a instrução dos valores.
            $stmt = mysqli_prepare($ligacao, $sql);

            // ESTUDO: Liga os valores aos ? pela ordem do SQL: s = texto; i = inteiro.
            mysqli_stmt_bind_param(
                $stmt,
                "ssii",
                $texto,
                $foto,
                $id_user,
                $id_post
            );

            if (mysqli_stmt_execute($stmt)) {

                // ESTUDO: Confirma que a operação alterou/inseriu uma linha; executar sem erro não basta.
                if (mysqli_stmt_affected_rows($stmt) > 0) {

                    echo "<h4>Resposta inserida com sucesso!</h4>";

                } else {

                    echo "<h4>Post ou utilizador indisponível!</h4>";

                }

            } else {

                echo "<h4>Ocorreu um erro!</h4>";

            }

            mysqli_stmt_close($stmt);

        } catch (mysqli_sql_exception $e) {

            echo "<h4>Não foi possível inserir a resposta!</h4>";

        }
    }

    // ESTUDO: Fecha a ligação quando já não há consultas a executar neste ficheiro.
    mysqli_close($ligacao);

    ?>

    <br><br>

    <a href="listar_p.php?tema=Todos">Continuar</a>

</body>

</html>