<?php
// processa_recuperacao.php
session_start();

require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


$usuarios = [
    'aluno@fatec.sp.gov.br',
    'davisgama15@gmail.com'
];


// Garante método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['msg'] = 'Método inválido.';
    header('Location: esqueci_senha.php');
    exit;
}

$email = $_POST['email'] ?? '';

if (!in_array($email, $usuarios)) {
    $_SESSION['msg'] = 'E-mail não encontrado.';
    header('Location: esqueci_senha.php');
    exit;
}

// Senha temporária exigida pelo professor
$novaSenha = "Fatec2025SI";

// Enviar o e-mail
try {
    $mail = new PHPMailer(true);

    // Config SMTP
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'davisgama15@gmail.com';
    $mail->Password   = 'uazp cmdc epap myme';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    $mail->setFrom('davisgama15@gmail.com', 'Sistema - Recuperação de Senha');
    $mail->addAddress($email);

    $mail->isHTML(true);
    $mail->Subject = 'Recuperação de Senha - Sistema P2';
    $mail->Body = "
        <h3>Sua senha foi redefinida</h3>
        <p>A nova senha temporária é:</p>
        <p><strong>{$novaSenha}</strong></p>
        <p>Faça login e altere sua senha.</p>
    ";

    $mail->AltBody = "Sua nova senha temporária é: {$novaSenha}.";

    $mail->send();

    $_SESSION['msg'] = 'Senha enviada com sucesso para seu e-mail.';
    header('Location: index.php');
    exit;

} catch (Exception $e) {
    $_SESSION['msg'] = 'Erro ao enviar e-mail.';
    header('Location: esqueci_senha.php');
    exit;
}
