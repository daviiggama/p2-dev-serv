<?php
session_start();

require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


$usuarios = [
    [
        'email'      => 'davisgama15@gmail.com',
        'nome'       => 'Aluno ',
        'senha_hash' => '$2y$10$XIfFN7TJhgTaV.tUbDSsqugxX7QFIlwvMMQk5Kz50nnHnTPR.diaq'
    ]
];


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['msg'] = 'Método inválido.';
    header('Location: index.php');
    exit;
}

$email = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';

$usuarioEncontrado = null;

foreach ($usuarios as $u) {
    if ($u['email'] === $email && password_verify($senha, $u['senha_hash'])) {
        $usuarioEncontrado = $u;
        break;
    }
}

if ($usuarioEncontrado) {
    $_SESSION['usuario'] = [
        'nome'  => $usuarioEncontrado['nome'],
        'email' => $usuarioEncontrado['email']
    ];


    try {
        $mail = new PHPMailer(true);

        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'davisgama15@gmail.com';
        $mail->Password   = 'uazp cmdc epap myme';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom('davisgama15@gmail.com', 'Sistema de Login P2');
        $mail->addAddress('marcos.sousa12@fatec.sp.gov.br');

        $mail->isHTML(true);
        $mail->Subject = 'Acesso bem-sucedido ao Sistema';

        $dataHora = date('d/m/Y H:i:s');
        $mail->Body = "
            <h3>Acesso ao sistema</h3>
            <p>Um login foi realizado com sucesso.</p>
            <p><strong>Usuário:</strong> {$usuarioEncontrado['email']}</p>
            <p><strong>Data e hora do acesso:</strong> {$dataHora}</p>
        ";

        $mail->AltBody = "Acesso bem-sucedido ao Sistema em {$dataHora} para o usuario {$usuarioEncontrado['email']}.";

        $mail->send();
    } catch (Exception $e) {
    }

    header('Location: home.php');
    exit;
} else {
    $_SESSION['msg'] = 'Usuário ou senha inválidos.';
    header('Location: index.php');
    exit;
}
