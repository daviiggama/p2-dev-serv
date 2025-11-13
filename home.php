<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Página Restrita</title>
    <style>
        body { font-family: Arial; padding: 30px; }
        .box {
            border: 1px solid #ccc;
            padding: 20px;
            width: 350px;
            margin: auto;
            border-radius: 8px;
        }
        a { display: block; margin-top: 15px; }
    </style>
</head>
<body>

<div class="box">
    <h2>Bem-vindo à Fatec</h2>

    <p><strong>Usuário:</strong> <?= $_SESSION['usuario']['nome']; ?></p>
    <p><strong>E-mail:</strong> <?= $_SESSION['usuario']['email']; ?></p>

    <a href="index.php">Sair</a>
</div>

</body>
</html>
