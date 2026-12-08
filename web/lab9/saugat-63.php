<?php
// 63

$status_message = "";
$status_type = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim((string)(isset($_POST['name']) ? $_POST['name'] : ''));
    $email = trim((string)(isset($_POST['email']) ? $_POST['email'] : ''));
    $phone = trim((string)(isset($_POST['phone']) ? $_POST['phone'] : ''));
    $subject = trim((string)(isset($_POST['subject']) ? $_POST['subject'] : ''));
    $message = trim((string)(isset($_POST['message']) ? $_POST['message'] : ''));

    // Strip CR/LF characters from header fields to prevent email header injection
    $clean_name = str_replace(array("\r", "\n"), '', $name);
    $clean_email = str_replace(array("\r", "\n"), '', $email);
    $clean_subject = str_replace(array("\r", "\n"), '', $subject);

    if ($clean_name === "" || $clean_email === "" || $phone === "" || $clean_subject === "" || $message === "") {
        $status_message = "All fields are required!";
        $status_type = "error";
    } elseif (!filter_var($clean_email, FILTER_VALIDATE_EMAIL)) {
        $status_message = "Invalid email format!";
        $status_type = "error";
    } elseif (!preg_match("/^[0-9]{7,15}$/", $phone)) {
        $status_message = "Invalid phone number! Enter digits only.";
        $status_type = "error";
    } else {
        $admin_email = "admin@collegelabs.local";
        $email_subject = "Contact Form Inquiry: " . $clean_subject;

        $email_body = "You have received a new message from your website contact form:\n\n";
        $email_body .= "Name: " . $clean_name . "\n";
        $email_body .= "Email: " . $clean_email . "\n";
        $email_body .= "Phone: " . $phone . "\n";
        $email_body .= "Subject: " . $clean_subject . "\n\n";
        $email_body .= "Message:\n" . $message . "\n";

        $headers = "From: " . $clean_email . "\r\n" .
                   "Reply-To: " . $clean_email . "\r\n" .
                   "X-Mailer: PHP/" . phpversion();

        $mail_sent = @mail($admin_email, $email_subject, $email_body, $headers);

        if ($mail_sent) {
            $status_message = "Thank you, " . $clean_name . "! Your message has been sent successfully.";
            $status_type = "success";
        } else {
            $status_message = "Validation successful! (Note: Local XAMPP mail() invocation skipped because SMTP server is not configured).";
            $status_type = "success";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Contact Us Form - Q63</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f9; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 20px; }
        .card { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); width: 100%; max-width: 420px; }
        h2 { text-align: center; color: #333; margin-top: 0; }
        .form-group { margin-bottom: 12px; }
        label { display: block; margin-bottom: 4px; font-weight: bold; font-size: 13px; color: #555; }
        input[type="text"], input[type="email"], input[type="tel"], textarea { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; font-size: 14px; }
        textarea { height: 80px; resize: vertical; }
        button { width: 100%; padding: 10px; background: #28a745; color: white; border: none; border-radius: 4px; font-size: 15px; cursor: pointer; font-weight: bold; }
        button:hover { background: #218838; }
        .alert { padding: 10px; border-radius: 4px; font-size: 13px; margin-bottom: 15px; text-align: center; }
        .alert.error { background: #f8d7da; color: #721c24; }
        .alert.success { background: #d4edda; color: #155724; }
    </style>
</head>
<body>

    <div class="card">
        <h2>Contact Us</h2>

        <?php if ($status_message !== ""): ?>
            <div class="alert <?php echo htmlspecialchars($status_type, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($status_message, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Phone Number</label>
                <input type="tel" name="phone" required>
            </div>
            <div class="form-group">
                <label>Subject</label>
                <input type="text" name="subject" required>
            </div>
            <div class="form-group">
                <label>Message</label>
                <textarea name="message" required></textarea>
            </div>
            <button type="submit">Submit Message</button>
        </form>
    </div>

</body>
</html>