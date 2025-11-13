<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

// Se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $assunto = $_POST['assunto'];
    $mensagem = $_POST['mensagem'];

    // Configurações do servidor SMTP (sua conta Gmail)
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp-relay.brevo.com';// Criar cadastro no brevo
        $mail->SMTPAuth = true;
        $mail->Username = 'seu email@smtp-brevo.com'; // clique na sua foto de perfil no brevo e SMTP - API
        $mail->Password = 'chaveGerada';// Gerar chave 
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;
        $mail->CharSet = 'UTF-8';

        // Remetente e destinatário
        $mail->setFrom('seu email@smtp-brevo.com', 'Site - Formulário');
        $mail->addAddress('seu email@smtp-brevo.com', 'seu Nome'); // pra onde será enviado

        // Conteúdo do email
        $mail->isHTML(true);
        $mail->Subject = "Novo contato: $assunto";
        $mail->Body = "
            <h3>Mensagem recebida pelo site</h3>
            <p><strong>Nome:</strong> $nome</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Mensagem:</strong><br>$mensagem</p>
        ";

        $mail->send();
        echo "<p style='color: green;'>Email enviado com sucesso! Obrigado por entrar em contato.</p>";
    } catch (Exception $e) {
        echo "<p style='color: red;'>Erro ao enviar email: {$mail->ErrorInfo}</p>";
    }
}
?>
