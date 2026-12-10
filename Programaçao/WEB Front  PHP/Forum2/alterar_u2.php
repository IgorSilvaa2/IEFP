<?php
// ESTUDO | Guardar alterações administrativas
// O administrador pode selecionar outro ID. O nickname admin é reservado e a password vazia mantém o hash atual.
// ESTUDO: A autorização administrativa precisa de ocorrer antes de enviar HTML ao navegador.
include 'includes/valida_admin.php';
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
    <h2>Alterar Conta</h2>

    <?php

    // ESTUDO: Carrega o ficheiro que cria a variável $ligacao para esta página.
    include 'includes/liga_bd.php';

    // Receber os dados do formulário
    // ESTUDO: Recebe o identificador enviado pelo formulário e converte-o em inteiro.
    $id = (int) ($_POST['id'] ?? 0);
    $nick = trim($_POST['nick'] ?? '');
    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $data_nasc = $_POST['data_nasc'] ?? '';
    $pass = $_POST['pass'] ?? '';
    $foto = $_POST['foto'] ?? '';

    // Validar os campos obrigatórios
    if (
        $id <= 0 || $nick === '' || $nome === '' ||
        $email === '' || $data_nasc === ''
    ) {

        echo "<h4>Dados inválidos ou incompletos!</h4>";

        // Impedir que outro utilizador receba o nickname admin
    } elseif (
        strcasecmp($nick, "admin") == 0 &&
        $id !== (int) $_SESSION['id']
    ) {

        echo "<h4>Este nickname está reservado!</h4>";

        // Impedir a alteração do nickname do administrador
    } elseif (
        $id === (int) $_SESSION['id'] &&
        $nick !== 'admin'
    ) {

        echo "<h4>O nickname do administrador não pode ser alterado!</h4>";

    } else {

        // Proteger a nova password, caso seja preenchida
        // ESTUDO: O hash é unidirecional. Quando a edição fica vazia, null permite manter o valor com COALESCE.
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

            // ESTUDO: O SQL contém marcadores ?. O prepare separa a instrução dos valores.
            $stmt = mysqli_prepare($ligacao, $sql);

            // ESTUDO: Liga os valores aos ? pela ordem do SQL: s = texto; i = inteiro.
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

                // ESTUDO: Confirma que a operação alterou/inseriu uma linha; executar sem erro não basta.
                if (mysqli_stmt_affected_rows($stmt) > 0) {
                    echo "<h4>Registo alterado com sucesso!</h4>";
                } else {
                    echo "<h4>Nenhuma alteração efetuada!</h4>";
                }

            } else {

                echo "<h4>Erro ao alterar o registo!</h4>";

            }

            mysqli_stmt_close($stmt);

        } catch (mysqli_sql_exception $e) {

            echo "<h4>Não foi possível alterar o registo!</h4>";

        }
    }

    // ESTUDO: Fecha a ligação quando já não há consultas a executar neste ficheiro.
    mysqli_close($ligacao);

    ?>

    <br><br>

    <a href="gerir_u.php">Voltar</a>

</body>

</html>