<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - P2</title>
    <style>
        body { font-family: Arial; padding: 30px; }
        form { width: 300px; margin: auto; }
        input { width: 100%; padding: 10px; margin-top: 10px; }
        button { width: 100%; padding: 10px; margin-top: 15px; }
        a { display: block; margin-top: 10px; text-align: center; }
    </style>
</head>
<body>

<h2>Tela de Login</h2>

<?php
if (isset($_SESSION['msg'])) {
    echo "<p>{$_SESSION['msg']}</p>";
    unset($_SESSION['msg']);
}
?>

<form action="processa_login.php" method="POST">
    <label>Usuário ou E-mail:</label>
    <input type="text" name="email" required>

    <label>Senha:</label>
    <input type="password" name="senha" required>

    <button type="submit">Entrar</button>

    <a href="esqueci_senha.php">Esqueci a Senha</a>
</form>

</body>
</html>