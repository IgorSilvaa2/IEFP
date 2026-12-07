<?php
// ESTUDO | Formulário administrativo de edição
// Recebe o ID selecionado no painel, consulta a conta sem o hash e envia a alteração para alterar_u2.php.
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
    <h2>Alterar Conta</h2>
    <?php
    // ESTUDO: Carrega o ficheiro que cria a variável $ligacao para esta página.
    require 'includes/liga_bd.php';

    // Proteger os dados apresentados no HTML
    function proteger($valor)
    {
        // ESTUDO: Escapa caracteres especiais para apresentar texto/atributos HTML sem os interpretar como código.
        return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    // Identificar o utilizador e consultar apenas os dados do formulário
    // ESTUDO: Recebe o identificador enviado pelo formulário e converte-o em inteiro.
    $id = (int) ($_POST['id'] ?? 0);
    $linha = null;

    if ($id > 0) {
        $sql = "SELECT id, nick, nome, email, data_nasc, foto FROM t_user WHERE id = ?";
        // ESTUDO: O SQL contém marcadores ?. O prepare separa a instrução dos valores.
        $stmt = mysqli_prepare($ligacao, $sql);
        // ESTUDO: Liga os valores aos ? pela ordem do SQL: s = texto; i = inteiro.
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        // ESTUDO: Obtém o conjunto de linhas devolvido por um SELECT preparado.
        $resultado = mysqli_stmt_get_result($stmt);
        // ESTUDO: Lê uma linha como array associativo: por exemplo, $linha['nick'].
        $linha = mysqli_fetch_assoc($resultado);
        mysqli_stmt_close($stmt);
    }
    // ESTUDO: Fecha a ligação quando já não há consultas a executar neste ficheiro.
    mysqli_close($ligacao);

    if (!$linha) {
        echo "<h4>Utilizador inexistente ou inválido!</h4>";
    } else {
        ?>
        <hr>
        <form action="alterar_u2.php" method="POST">
            <p>Id: <input type="text" name="id" size="5" value="<?php echo (int) $linha['id']; ?>" readonly></p>
            <p>Nick: <input type="text" name="nick" size="20" maxlength="20" value="<?php echo proteger($linha['nick']); ?>"
                    required <?php if ($linha['nick'] === 'admin')
                        echo 'readonly'; ?>></p>
            <p>Nome: <input type="text" name="nome" size="80" maxlength="100"
                    value="<?php echo proteger($linha['nome']); ?>" required></p>
            <p>Email: <input type="email" name="email" size="50" maxlength="50"
                    value="<?php echo proteger($linha['email']); ?>" required></p>
            <p>Data de Nascimento: <input type="date" name="data_nasc" value="<?php echo proteger($linha['data_nasc']); ?>"
                    required></p>
            <p>Nova Password: <input type="password" name="pass" size="20" maxlength="20" placeholder="Opcional"
                    autocomplete="new-password"></p>
            <p>Foto (URL):<br><textarea name="foto" cols="80" rows="4"
                    maxlength="300"><?php echo proteger($linha['foto']); ?></textarea></p>
            <br><br>
            <input type="submit" value="Alterar">
            <input type="reset" value="Limpar">
            <input type="button" value="Cancelar" onclick="window.location.href='gerir_u.php';">
        </form>
        <?php
    }
    ?>
    <br><br>
    <a href="gerir_u.php">Voltar</a>
</body>

</html>