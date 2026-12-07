<?php
// ESTUDO | Ligação MySQL
// Cria $ligacao, usada nas consultas MySQLi. Nesta cópia de estudo os dados são locais; no alojamento, usa as credenciais do painel.

// Configuração local XAMPP. Não publicar root nem passwords no alojamento.
$servidor = "localhost";
$utilizador = "root";
$senha = "";
$bd = "bd_forum";

// Ligação à base de dados
$ligacao = mysqli_connect($servidor, $utilizador, $senha, $bd);

// Verificar a ligação
if (!$ligacao) {
    die("Erro na ligação: " . mysqli_connect_error());
}

mysqli_set_charset($ligacao, "utf8mb4");