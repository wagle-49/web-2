<?php
// 50

$username = "";
$email = "";
$dob = "";
$phone = "";
$errors = array();
$success_msg = "";

$storage_file = "users.csv";

if (!file_exists($storage_file)) {
    $file = fopen($storage_file, "w");
    if ($file) {
        fputcsv($file, array("Username", "Email", "Date of Birth (DD-MM-YYYY)", "Phone"));
        fclose($file);
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $raw_username = isset($_POST["username"]) ? trim((string)$_POST["username"]) : "";
    if ($raw_username === "") {
        $errors[] = "Username is required.";
    } else {
        $username = $raw_username;
        if (!preg_match("/^[a-zA-Z0-9_]{4,20}$/", $username)) {
            $errors[] = "Username must be 4-20 characters long and contain only letters, numbers, and underscores.";
        }
    }

    $raw_email = isset($_POST["email"]) ? trim((string)$_POST["email"]) : "";
    if ($raw_email === "") {
        $errors[] = "Email address is required.";
    } else {
        $email = $raw_email;
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Invalid email address format.";
        }
    }

    $raw_dob = isset($_POST["dob"]) ? trim((string)$_POST["dob"]) : "";
    if ($raw_dob === "") {
        $errors[] = "Date of Birth is required.";
    } else {
        $date_parts = explode('-', $raw_dob);
        if (count($date_parts) === 3 && checkdate((int)$date_parts[1], (int)$date_parts[2], (int)$date_parts[0])) {
            $timestamp = strtotime($raw_dob);
            if ($timestamp !== false && $timestamp > time()) {
                $errors[] = "Date of Birth cannot be in the future.";
            } else {
                $dob = $date_parts[2] . '-' . $date_parts[1] . '-' . $date_parts[0];
            }
        } else {
            $errors[] = "Invalid Date of Birth selected.";
        }
    }

    $raw_phone = isset($_POST["phone"]) ? trim((string)$_POST["phone"]) : "";
    if ($raw_phone === "") {
        $errors[] = "Phone number is required.";
    } else {
        $phone = $raw_phone;
        if (!preg_match("/^[0-9]{10}$/", $phone)) {
            $errors[] = "Phone number must be exactly 10 digits.";
        }
    }

    if (empty($errors)) {
        $file = fopen($storage_file, "a");
        if ($file) {
            fputcsv($file, array($username, $email, $dob, $phone));
            fclose($file);
            $success_msg = "Registration successful! Data validated and stored securely.";
            $username = "";
            $email = "";
            $dob = "";
            $phone = "";
        } else {
            $errors[] = "Unable to open storage file for writing.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Registration System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 500px;
            margin: 30px auto;
            background-color: #f4f6f9;
            color: #333;
            padding: 10px;
        }
        h2 {
            color: #2c3e50;
        }
        .card {
            background: #ffffff;
            padding: 25px;
            border-radius: 6px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"], input[type="date"] {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        input[type="submit"] {
            padding: 10px 18px;
            background-color: #2980b9;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 15px;
        }
        input[type="submit"]:hover {
            background-color: #1f6391;
        }
        .error-box {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
            border: 1px solid #f5c6cb;
        }
        .success-box {
            background-color: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
            border: 1px solid #c3e6cb;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>User Registration Form</h2>

    <?php if (!empty($errors)): ?>
        <div class="error-box">
            <b>Please fix the following errors:</b>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars((string)$error, ENT_QUOTES, 'UTF-8'); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($success_msg !== ""): ?>
        <div class="success-box"><?php echo htmlspecialchars($success_msg, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label>Username:</label>
            <input type="text" name="username" value="<?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>

        <div class="form-group">
            <label>Email Address:</label>
            <input type="text" name="email" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>

        <div class="form-group">
            <label>Date of Birth:</label>
            <input type="date" name="dob" value="<?php echo htmlspecialchars($dob, ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>

        <div class="form-group">
            <label>Phone Number (10 digits):</label>
            <input type="text" name="phone" value="<?php echo htmlspecialchars($phone, ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>

        <input type="submit" value="Register">
    </form>
</div>

</body>
</html>