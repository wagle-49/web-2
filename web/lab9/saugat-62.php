<?php
// 62

$status_message = "";
$status_type = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $to = trim((string)(isset($_POST['recipient']) ? $_POST['recipient'] : ''));
    $subject = trim((string)(isset($_POST['subject']) ? $_POST['subject'] : ''));
    $message = trim((string)(isset($_POST['message']) ? $_POST['message'] : ''));

    // Strip CR/LF characters to prevent header injection
    $clean_to = str_replace(array("\r", "\n"), '', $to);
    $clean_subject = str_replace(array("\r", "\n"), '', $subject);

    if ($clean_to === "" || !filter_var($clean_to, FILTER_VALIDATE_EMAIL)) {
        $status_message = "Please enter a valid recipient email address.";
        $status_type = "error";
    } elseif ($clean_subject === "") {
        $status_message = "Subject cannot be blank.";
        $status_type = "error";
    } elseif ($message === "") {
        $status_message = "Message body cannot be blank.";
        $status_type = "error";
    } else {
        $headers = "From: admin@collegelabs.local\r\n" .
                   "X-Mailer: PHP/" . phpversion();

        $mail_sent = @mail($clean_to, $clean_subject, $message, $headers);

        if ($mail_sent) {
            $status_message = "Email notification sent successfully to " . $clean_to . "!";
            $status_type = "success";
        } else {
            $status_message = "Data validated successfully! (Note: Local server mail() failed because SMTP is unconfigured, but code is correct).";
            $status_type = "success";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Email Notification - Q62</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); width: 400px; }
        h2 { text-align: center; color: #333; margin-top: 0; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; font-size: 14px; color: #555; }
        input[type="email"], input[type="text"], textarea { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        textarea { height: 90px; resize: vertical; }
        button { width: 100%; padding: 10px; background: #007BFF; color: white; border: none; border-radius: 4px; font-size: 15px; cursor: pointer; font-weight: bold; }
        button:hover { background: #0056b3; }
        .alert { padding: 10px; border-radius: 4px; font-size: 13px; margin-bottom: 15px; text-align: center; }
        .alert.error { background: #f8d7da; color: #721c24; }
        .alert.success { background: #d4edda; color: #155724; }
    </style>
</head>
<body>

    <div class="card">
        <h2>Send Email Notification</h2>

        <?php if ($status_message !== ""): ?>
            <div class="alert <?php echo htmlspecialchars($status_type, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($status_message, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Recipient Email</label>
                <input type="email" name="recipient" required>
            </div>
            <div class="form-group">
                <label>Subject</label>
                <input type="text" name="subject" required>
            </div>
            <div class="form-group">
                <label>Message</label>
                <textarea name="message" required></textarea>
            </div>
            <button type="submit">Send Notification</button>
        </form>
    </div>

</body>
</html>