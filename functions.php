<?php
function send_email($to, $subject, $message) {
    // Në një sistem real, këtu do të përdorej një shërbim email
    // Për demonstrim, ne do të shkruajmë në një skedar log
    $log = "Dërguar te: $to\nSubjekti: $subject\nMesazhi:\n$message\n\n";
    file_put_contents('email_log.txt', $log, FILE_APPEND);
    return true;
}
?>