<?php
include 'includes/valida.php';
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Forum dos Programadores - IS</title>
</head>

<body>
    <h1>Forum dos Programadores - IS</h1>
    <h2>Listar Posts</h2>

    <?php
    include 'includes/liga_bd.php';

    $tema = "SELECT DISTINCT(tema) FROM t_post WHERE apagado=0 ORDER BY tema";
    echo "<form action='listar_p.php' method='get'>";
    echo "<select name='tema'>";
    echo "<option value='Todos'>Todos</option>";

    $res_tema = mysqli_query($ligacao, $tema) or die(mysqli_error($ligacao));

    while ($linha_res = mysqli_fetch_assoc($res_tema)) {
        echo "<option value='" . $linha_res['tema'] . "'>" . $linha_res['tema'] . "</option>";
    }
    echo "</select><input type='submit' value='Filtrar'></form>";

    // Garante que existe um valor padrão caso abra a página direto sem clicar em Filtrar
    $tema_selecionado = isset($_GET['tema']) ? mysqli_real_escape_string($ligacao, $_GET['tema']) : 'Todos';

    if (strcmp($tema_selecionado, 'Todos') == 0) {
        $sql = "SELECT * FROM t_post WHERE apagado = 0";
    } else {
        $sql = "SELECT * FROM t_post WHERE apagado = 0 AND tema = '" . $tema_selecionado . "'";
    }

    $resultado = mysqli_query($ligacao, $sql) or die(mysqli_error($ligacao));
    $numreg = 0;

    while ($linha = mysqli_fetch_assoc($resultado)) {
        echo "<h3>Id: " . $linha['id'] . "</h3>";
        echo "<b>Tema:</b> " . $linha['tema'] . "<br>";
        echo "<b>Título:</b> " . $linha['titulo'] . "<br>";
        echo "<b>Texto:</b> " . $linha['texto'] . "<br>";
        echo "<b>Foto:</b><br> <img src='" . $linha['foto'] . "' height='100'><br>";

        $sql2 = "SELECT * FROM t_user WHERE id = " . $linha['id_user'];
        $resultado2 = mysqli_query($ligacao, $sql2) or die(mysqli_error($ligacao));
        $linha2 = mysqli_fetch_assoc($resultado2);
        
        echo "<h3>Nick: " . $linha2['nick'] . "</h3>";
        ?>
        <form action="inserir_r.php" method="POST">
            <input type="hidden" value="<?php echo $linha['id']; ?>" name="id_post"><br>
            <input type="submit" value="Ver Respostas / Responder">
        </form>
        <?php
        echo "<hr>";
        $numreg = $numreg + 1;
    }
    echo "N. de Postagens > " . $numreg;
    mysqli_close($ligacao);
    ?>

    <br><br>
    <input type="button" value="Voltar ao menu" onclick="window.location.href='login2.php';">
</body>

</html>
