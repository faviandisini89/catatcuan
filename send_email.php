<?php
// File: send_email.php
// Fungsi: Mengirim kode OTP/verifikasi email CatatCuan menggunakan PHPMailer + SMTP Gmail.
// Catatan: Pastikan sudah menjalankan: composer require phpmailer/phpmailer

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/vendor/autoload.php';

function kirimKodeVerifikasi($emailTujuan, $namaTujuan, $kode)
{
    $mail = new PHPMailer(true);

    try {
        // Konfigurasi SMTP Gmail
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;

        // GANTI bagian ini dengan email pengirim dan App Password Gmail kamu
        $mail->Username = 'MASUKKAN_EMAIL_PENGIRIM_ANDA';
        $mail->Password = 'MASUKKAN_APP_PASSWORD_ANDA';

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Identitas pengirim
        $mail->setFrom('EMAIL_PENGIRIM_ANDA@gmail.com', 'CatatCuan');
        $mail->addAddress($emailTujuan, $namaTujuan);

        // Format email
        $mail->isHTML(true);
        $mail->Subject = 'Kode Verifikasi Akun CatatCuan';

        $namaAman = htmlspecialchars($namaTujuan, ENT_QUOTES, 'UTF-8');
        $kodeAman = htmlspecialchars($kode, ENT_QUOTES, 'UTF-8');

        $mail->Body = '
        <div style="font-family: Arial, sans-serif; background:#f4f9fb; padding:30px; color:#0f172a;">
            <div style="max-width:540px; margin:auto; background:#ffffff; border-radius:18px; padding:28px; border:1px solid #e2e8f0; box-shadow:0 10px 30px rgba(15,23,42,.08);">
                <h2 style="color:#0ea5a3; margin-top:0; margin-bottom:8px;">Verifikasi Akun CatatCuan</h2>
                <p style="margin-top:0; color:#64748b;">Kelola keuanganmu dengan lebih mudah.</p>

                <p>Halo <b>' . $namaAman . '</b>,</p>
                <p>Terima kasih sudah mendaftar di <b>CatatCuan</b>. Masukkan kode berikut untuk memverifikasi akun kamu:</p>

                <div style="font-size:32px; font-weight:bold; letter-spacing:8px; background:#f1f5f9; padding:18px; text-align:center; border-radius:14px; color:#0f172a; margin:22px 0;">
                    ' . $kodeAman . '
                </div>

                <p>Kode ini berlaku selama <b>10 menit</b>.</p>
                <p style="color:#64748b; font-size:14px; margin-bottom:0;">
                    Jika kamu tidak merasa mendaftar di CatatCuan, abaikan email ini.
                </p>
            </div>
        </div>';

        $mail->AltBody = "Kode verifikasi CatatCuan kamu adalah: $kode. Kode berlaku selama 10 menit.";

        $mail->send();
        return true;
    } catch (Exception $e) {
        // Untuk keamanan, jangan tampilkan detail error SMTP ke user umum.
        // Kalau debugging lokal, boleh sementara aktifkan baris di bawah:
        // error_log('Gagal kirim email: ' . $mail->ErrorInfo);
        return false;
    }
}
