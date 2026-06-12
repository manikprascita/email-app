<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

if(isset($_POST['kirim'])){

    $nama  = $_POST['nama'];
    $email = $_POST['email'];

    $mail = new PHPMailer(true);

    try {

        // SMTP Configuration
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'yogaprasyogapras55@gmail.com';
        $mail->Password   = 'demk ccwz gczu vylg';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Sender
        $mail->setFrom('manikprascita22@gmail.com', 'Sistem Pendaftaran');

        // Receiver
        $mail->addAddress($email, $nama);

        // Email format
        $mail->isHTML(true);
        $mail->Subject = 'Konfirmasi Pendaftaran';

        $mail->Body = "
        <div style='max-width:600px;margin:auto;
                    font-family:Arial,sans-serif;
                    background:#ffffff;
                    border-radius:15px;
                    overflow:hidden;
                    box-shadow:0 0 15px rgba(0,0,0,.1);'>

            <div style='background:linear-gradient(135deg,#89CFF0,#60A5FA);
            color:white;
            padding:30px;
            text-align:center;'>
            
                <h1 style='margin:0;'>Pendaftaran Berhasil</h1>
                <p>Terima kasih telah melakukan registrasi</p>
            </div>

            <div style='padding:30px;'>

                <h2>Halo, $nama 👋</h2>

                <p>
                    Data pendaftaran Anda telah berhasil diterima.
                </p>

                <table style='width:100%;
                               border-collapse:collapse;
                               margin-top:20px;'>

                    <tr>
                        <td style='padding:10px;
                                   border:1px solid #ddd;'>
                                   Nama
                        </td>

                        <td style='padding:10px;
                                   border:1px solid #ddd;'>
                                   $nama
                        </td>
                    </tr>

                    <tr>
                        <td style='padding:10px;
                                   border:1px solid #ddd;'>
                                   Email
                        </td>

                        <td style='padding:10px;
                                   border:1px solid #ddd;'>
                                   $email
                        </td>
                    </tr>

                </table>

                <div style='text-align:center;margin-top:30px;'>

    <span style='background:#22c55e;
                 color:white;
                 padding:10px 20px;
                 border-radius:20px;'>

        ✓ Data Terkonfirmasi

    </span>

</div>

            </div>

            <div style='background:#f5f5f5;
                        padding:15px;
                        text-align:center;
                        color:#89CFF0;'>

                © 2026 Sistem Pendaftaran

            </div>

        </div>
        ";

        $mail->send();

        echo "
        <div style='
            width:500px;
            margin:50px auto;
            padding:20px;
            text-align:center;
            background:#dcfce7;
            color:#166534;
            border-radius:10px;
            font-family:Arial;
        '>
            ✅ Email berhasil dikirim ke <b>$email</b>
        </div>
        ";

    } catch (Exception $e) {

        echo "
        <div style='
            width:500px;
            margin:50px auto;
            padding:20px;
            text-align:center;
            background:#fee2e2;
            color:#991b1b;
            border-radius:10px;
            font-family:Arial;
        '>
            ❌ Email gagal dikirim<br>
            {$mail->ErrorInfo}
        </div>
        ";
    }
}
?>