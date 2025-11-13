<?php
// esqueci_senha.php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Recuperação de Senha</title>
    <style>
        body { font-family: Arial; padding: 30px; }
        form { width: 300px; margin: auto; }
        input { width: 100%; padding: 10px; margin-top: 10px; }
        button { width: 100%; padding: 10px; margin-top: 15px; }
        a { display: block; margin-top: 10px; text-align: center; }
    </style>
</head>
<body>

<h2>Recuperar Senha</h2>

<?php
if (isset($_SESSION['msg'])) {
    echo "<p>{$_SESSION['msg']}</p>";
    unset($_SESSION['msg']);
}
?>

<form action="processa_recuperacao.php" method="POST">
    <label>E-mail cadastrado:</label>
    <input type="email" name="email" required>

    <button type="submit">Recuperar Senha</button>

    <a href="index.php">Voltar para o Login</a>
</form>

</body>
</html>
