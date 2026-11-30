<?php
require_once 'config.php'; // Shto këtë rresht në fillim

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

function send_order_email($order, $order_items) {
    $mail = new PHPMailer(true);
    
    try {
        // Konfigurimi i serverit SMTP
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USER;
        $mail->Password   = SMTP_PASS;
        $mail->SMTPSecure = SMTP_SECURE;
        $mail->Timeout    = 10;
        $mail->Port       = SMTP_PORT;
        $mail->CharSet    = 'UTF-8';

        // Dërguesi dhe marrësi
        $mail->setFrom(SMTP_USER, 'Sistemi i Ndricimit Solar');
        $mail->addAddress(ADMIN_EMAIL, 'Esmerald Suparaku');
        
        // Lënda dhe përmbajtja
        $mail->Subject = 'Porosi e re #' . $order['id'];
        
        // Ndërto mesazhin në HTML
        $message = "<h1 style='color: #1a73e8;'>Porosi e re #{$order['id']}</h1>";
        $message .= "<p style='font-size: 16px;'>Ju keni një porosi të re nga klienti:</p>";
        
        $message .= "<h2 style='color: #1a73e8;'>Detajet e Klientit</h2>";
        $message .= "<table style='width: 100%; border-collapse: collapse; margin-bottom: 20px;'>";
        $message .= "<tr><td style='padding: 8px; border-bottom: 1px solid #eee;'><strong>Emri i Plotë:</strong></td><td style='padding: 8px; border-bottom: 1px solid #eee;'>{$order['full_name']}</td></tr>";
        $message .= "<tr><td style='padding: 8px; border-bottom: 1px solid #eee;'><strong>Email:</strong></td><td style='padding: 8px; border-bottom: 1px solid #eee;'>{$order['email']}</td></tr>";
        $message .= "<tr><td style='padding: 8px; border-bottom: 1px solid #eee;'><strong>Telefoni:</strong></td><td style='padding: 8px; border-bottom: 1px solid #eee;'>{$order['phone']}</td></tr>";
        $message .= "<tr><td style='padding: 8px; border-bottom: 1px solid #eee;'><strong>Adresa:</strong></td><td style='padding: 8px; border-bottom: 1px solid #eee;'>{$order['address']}</td></tr>";
        $message .= "<tr><td style='padding: 8px;'><strong>Qyteti:</strong></td><td style='padding: 8px;'>{$order['city']}</td></tr>";
        $message .= "</table>";
        
        $message .= "<h2 style='color: #1a73e8;'>Detajet e Porosisë</h2>";
        $message .= "<table style='width: 100%; border-collapse: collapse; margin-bottom: 20px;'>";
        $message .= "<tr><td style='padding: 8px; border-bottom: 1px solid #eee;'><strong>ID e Porosisë:</strong></td><td style='padding: 8px; border-bottom: 1px solid #eee;'>{$order['id']}</td></tr>";
        $message .= "<tr><td style='padding: 8px; border-bottom: 1px solid #eee;'><strong>Data:</strong></td><td style='padding: 8px; border-bottom: 1px solid #eee;'>" . date('d/m/Y H:i', strtotime($order['created_at'])) . "</td></tr>";
        $message .= "<tr><td style='padding: 8px; border-bottom: 1px solid #eee;'><strong>Metoda e Pagesës:</strong></td><td style='padding: 8px; border-bottom: 1px solid #eee;'>" . ($order['payment_method'] === 'card' ? 'Kartë Krediti' : 'Para në Dorë') . "</td></tr>";
        $message .= "<tr><td style='padding: 8px; border-bottom: 1px solid #eee;'><strong>Transporti:</strong></td><td style='padding: 8px; border-bottom: 1px solid #eee;'>" . number_format($order['shipping_cost'], 2) . " €</td></tr>";
        $message .= "<tr><td style='padding: 8px;'><strong>Totali:</strong></td><td style='padding: 8px;'>" . number_format($order['total_price'], 2) . " €</td></tr>";
        $message .= "</table>";
        
        $message .= "<h2 style='color: #1a73e8;'>Artikujt e Porosisë</h2>";
        $message .= "<table border='1' cellpadding='10' style='border-collapse: collapse; width: 100%;'>";
        $message .= "<thead><tr style='background-color: #f8f9fa;'><th>Produkti</th><th>Çmimi</th><th>Sasia</th><th>Total</th></tr></thead>";
        $message .= "<tbody>";
        
        foreach ($order_items as $item) {
            $product_total = $item['price'] * $item['quantity'];
            $message .= "<tr>";
            $message .= "<td>{$item['name']}</td>";
            $message .= "<td>" . number_format($item['price'], 2) . " €</td>";
            $message .= "<td>{$item['quantity']}</td>";
            $message .= "<td>" . number_format($product_total, 2) . " €</td>";
            $message .= "</tr>";
        }
        
        $message .= "</tbody>";
        $message .= "</table>";
        
        $mail->isHTML(true);
        $mail->Body = $message;
        $mail->AltBody = "Porosi e re #{$order['id']}\n\n" .
                         "Klienti: {$order['full_name']}\n" .
                         "Email: {$order['email']}\n" .
                         "Telefoni: {$order['phone']}\n" .
                         "Adresa: {$order['address']}, {$order['city']}\n" .
                         "Totali: " . number_format($order['total_price'], 2) . " €";
        
        deliver($mail);
        return true;
    } catch (Exception $e) {
        error_log("[" . date('Y-m-d H:i:s') . "] Gabim në dërgimin e email-it: " . $e->getMessage());
        return false;
    }
}

// Shto këtë funksion në fund të mail_functions.php
function send_custom_email($to_email, $to_name, $subject, $body) {
    $mail = new PHPMailer(true);
    
    try {
        // Konfigurimi i serverit SMTP
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USER;
        $mail->Password   = SMTP_PASS;
        $mail->SMTPSecure = SMTP_SECURE;
        $mail->Timeout    = 10;
        $mail->Port       = SMTP_PORT;
        $mail->CharSet    = 'UTF-8';

        // Dërguesi dhe marrësi
        $mail->setFrom(SMTP_USER, 'Sistemi i Ndricimit Solar');
        $mail->addAddress($to_email, $to_name);
        
        // Lënda dhe përmbajtja
        $mail->Subject = $subject;
        $mail->isHTML(true);
        $mail->Body = nl2br($body);
        $mail->AltBody = strip_tags($body);
        
        deliver($mail);
        return true;
    } catch (Exception $e) {
        error_log("Gabim në dërgimin e email-it: " . $e->getMessage());
        return false;
    }
}

// Njofton adminin (ADMIN_EMAIL) për një formular/pyetje të re. Nuk e prish kurrë faqen nëse dështon.
function notify_admin($subject, $fields, $reply_to = null, $reply_name = '') {
    if (!SMTP_PASS && !getenv('RESEND_API_KEY')) { error_log('notify_admin: mungon RESEND_API_KEY dhe SMTP_PASS'); return false; }
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = SMTP_HOST; $mail->SMTPAuth = true;
        $mail->Username = SMTP_USER; $mail->Password = SMTP_PASS;
        $mail->SMTPSecure = SMTP_SECURE; $mail->Port = SMTP_PORT;
        $mail->Timeout = 10; $mail->CharSet = 'UTF-8';
        $mail->setFrom(SMTP_USER, 'Sistemi i Ndricimit Solar');
        $mail->addAddress(ADMIN_EMAIL, 'Esmerald Suparaku');
        if ($reply_to && filter_var($reply_to, FILTER_VALIDATE_EMAIL)) $mail->addReplyTo($reply_to, $reply_name);
        $mail->Subject = $subject;
        $html = "<h2>" . htmlspecialchars($subject) . "</h2><table cellpadding='6'>";
        $text = $subject . "\n\n";
        foreach ($fields as $k => $v) {
            $html .= "<tr><td><strong>" . htmlspecialchars($k) . ":</strong></td><td>" . nl2br(htmlspecialchars((string)$v)) . "</td></tr>";
            $text .= "$k: $v\n";
        }
        $mail->isHTML(true); $mail->Body = $html . "</table>"; $mail->AltBody = $text;
        deliver($mail);
        return true;
    } catch (Throwable $e) {
        error_log('notify_admin: ' . $e->getMessage());
        return false;
    }
}


// Dërgon email-in: me Resend (HTTPS) nëse RESEND_API_KEY është vendosur, përndryshe me SMTP.
function deliver(PHPMailer $mail) {
    $key = getenv('RESEND_API_KEY');
    if (!$key) { $mail->send(); return; }
    $from = getenv('RESEND_FROM') ?: 'Sistemi i Ndricimit Solar <onboarding@resend.dev>';
    $payload = [
        'from' => $from,
        'to' => array_keys($mail->getAllRecipientAddresses()),
        'subject' => $mail->Subject,
        'html' => $mail->Body,
        'text' => $mail->AltBody,
    ];
    $reply = array_keys($mail->getReplyToAddresses());
    if ($reply) $payload['reply_to'] = $reply;
    $ch = curl_init('https://api.resend.com/emails');
    curl_setopt_array($ch, [
        CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 15,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Authorization: Bearer ' . $key],
        CURLOPT_POSTFIELDS => json_encode($payload),
    ]);
    $resp = curl_exec($ch); $code = curl_getinfo($ch, CURLINFO_HTTP_CODE); curl_close($ch);
    if ($code < 200 || $code >= 300) throw new Exception("Resend HTTP $code: $resp");
}
