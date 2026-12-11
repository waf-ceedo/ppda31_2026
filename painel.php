<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit;
}
$nome = htmlspecialchars($_SESSION['usuario_nome']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel - Avaliação de Recuperação</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="caixa">
        <h1>Login realizado com sucesso!</h1>
        <p class="ok">Bem-vindo(a), <strong><?= $nome ?></strong>.</p>
        <p>Sistema publicado em: <strong><?= htmlspecialchars($_SERVER['HTTP_HOST']) ?></strong></p>
        <p>Data/hora do servidor: <?= date('d/m/Y H:i:s') ?></p>
        <a class="botao" href="logout.php">Sair</a>
    </div>
</body>
</html>
