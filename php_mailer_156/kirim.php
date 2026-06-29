<?php

require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$nama  = $_POST['nama_user'];
$email = $_POST['email_user'];

$mailer = new PHPMailer(true);

try {

    $mailer->isSMTP();
    $mailer->Host       = 'smtp.gmail.com';
    $mailer->SMTPAuth   = true;
    $mailer->Username   = 'riskialwawa@gmail.com';
    $mailer->Password   = 'yuqe rscc jeer feeu';
    $mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mailer->Port       = 587;

    $mailer->setFrom('riskialwawa@gmail.com', 'Pendaftaran');
    $mailer->addAddress($email, $nama);

    $mailer->isHTML(true);
    $mailer->Subject = 'Pendaftaran Diterima';
    $mailer->Body    = "
        <p>Halo <strong>$nama</strong>,</p>
        <p>Data kamu sudah kami terima. Terima kasih!</p>
        <p>Salam,<br>Admin</p>
    ";

    $mailer->send();

    echo "<p>Sukses! Email dikirim ke $email</p>";

} catch (Exception $e) {
    echo "<p>Gagal: {$mailer->ErrorInfo}</p>";
}