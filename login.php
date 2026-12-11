<?php
session_start();
require_once "conexao.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$usuario = trim($_POST['usuario'] ?? '');
$senha   = $_POST['senha'] ?? '';

if ($usuario === '' || $senha === '') {
    header("Location: index.php?erro=2");
    exit;
}

$sql  = "SELECT id, nome, usuario, senha FROM usuarios WHERE usuario = ? LIMIT 1";
$stmt = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($stmt, "s", $usuario);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);
$dados     = mysqli_fetch_assoc($resultado);

if ($dados && password_verify($senha, $dados['senha'])) {
    session_regenerate_id(true);
    $_SESSION['usuario_id']   = $dados['id'];
    $_SESSION['usuario_nome'] = $dados['nome'];
    header("Location: painel.php");
    exit;
}

header("Location: index.php?erro=1");
exit;
