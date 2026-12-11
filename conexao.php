<?php
/*
 * conexao.php
 * Arquivo responsável por conectar o sistema ao banco de dados MySQL.
 *
 * O sistema detecta automaticamente se está rodando no computador
 * local (XAMPP) ou no servidor de produção (Hostinger).
 *
 * Preencha as credenciais de cada ambiente.
 */

$ambiente_local = in_array($_SERVER['SERVER_NAME'] ?? 'localhost', ['localhost', '127.0.0.1']);

if ($ambiente_local) {
    // ===== AMBIENTE LOCAL (XAMPP) =====
    $host    = "";
    $usuario = "";
    $senha   = "";
    $banco   = "";
} else {
    // ===== AMBIENTE DE PRODUÇÃO (HOSTINGER) =====
    $host    = "";
    $usuario = "";
    $senha   = "";
    $banco   = "";
}

try {
    $conexao = mysqli_connect($host, $usuario, $senha, $banco);
    mysqli_set_charset($conexao, "utf8mb4");
} catch (mysqli_sql_exception $e) {
    die("<h3>Falha na conexão com o banco de dados.</h3><p>Detalhe: " . htmlspecialchars($e->getMessage()) . "</p>");
}
