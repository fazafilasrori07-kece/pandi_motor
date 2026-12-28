<?php

namespace App\Libraries;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class EmailHelper
{
    public static function send($to, $subject, $body)
    {
        $mail = new PHPMailer(true);

        try {
            $mail->SMTPDebug  = SMTP::DEBUG_SERVER;
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'cangkemedewe@gmail.com';
            $mail->Password   = 'iwcvzwukhjknirpq';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            $mail->setFrom('cangkemedewe@gmail.com', 'Pandi Motor');
            $mail->addAddress($to);
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $body;

            $mail->send();
            log_message('info', 'Email berhasil dikirim ke: ' . $to);
            return true;
        } catch (Exception $e) {
            log_message('error', 'Email gagal dikirim: ' . $mail->ErrorInfo);
            return false;
        }
    }
}