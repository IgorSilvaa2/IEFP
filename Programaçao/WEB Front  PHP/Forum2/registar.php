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
    <h2>Registo de Utilizadores</h2>

    <?php
    // ESTUDO | Criar conta
    // Valida campos, reserva admin, gera o hash da password e insere uma linha em t_user. Não confundir o hash com a password original.

    // Ligação à base de dados
    // ESTUDO: Carrega o ficheiro que cria a variável $ligacao para esta página.
    include 'includes/liga_bd.php';
    //incluir a função para validar a foto
    include 'includes/valida_Foto.php';

    if ($uploadOk==0) {
        echo'<h3>O seu ficheiro não foi enviado</h3>';
    }
    if ($uploadOk==1) {
        move_uploaded_file($_FILES['ficheiro']['tmp_name'],$target_file);
    }

    // Receber os dados do formulário
    $nick = trim($_POST['nick'] ?? '');
    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $data_nasc = $_POST['data_nasc'] ?? '';
    $pass = $_POST['pass'] ?? '';
    $foto = $foto ??'';

    // Verificar os campos obrigatórios
    if (
        $nick === '' || $pass === '' || $nome === '' ||
        $email === '' || $data_nasc === ''
    ) {

        echo "<h4>Preencha os campos obrigatórios!</h4>";

    } elseif (strcasecmp($nick, "admin") == 0) {

        echo "<h4>Este nickname está reservado!</h4>";

    } else {

        // Proteger a password antes de a guardar
        // ESTUDO: O hash é unidirecional: guarda-se o hash, nunca a password original.
        $pass = password_hash($pass, PASSWORD_DEFAULT);
        
        // Preparar a instrução SQL
        $sql = "INSERT INTO t_user
                (nick, nome, email, data_nasc, pass, foto)
                VALUES (?, ?, ?, ?, ?, ?)";

        try {

            // ESTUDO: O SQL contém marcadores ?. O prepare separa a instrução dos valores.
            $stmt = mysqli_prepare($ligacao, $sql);

            // Associar os valores aos parâmetros
            // ESTUDO: Liga os valores aos ? pela ordem do SQL: s = texto; i = inteiro.
            mysqli_stmt_bind_param(
                $stmt,
                "ssssss",
                $nick,
                $nome,
                $email,
                $data_nasc,
                $pass,
                $foto
            );

            // Executar a instrução SQL
            if (mysqli_stmt_execute($stmt)) {
                echo "<h1>Registo efetuado com sucesso!</h1>";
            } else {
                echo "<h4>Erro ao efetuar o registo!</h4>";
            }

            mysqli_stmt_close($stmt);

        } catch (mysqli_sql_exception $e) {

            echo "<h4>Não foi possível registar o utilizador!</h4>";

        }
    }

    // Fechar a ligação à base de dados
    // ESTUDO: Fecha a ligação quando já não há consultas a executar neste ficheiro.
    mysqli_close($ligacao);

    ?>

    <br><br>

    <input type="button" value="Voltar ao menu" onclick="window.open('index.html', '_self');">

</body>

</html>