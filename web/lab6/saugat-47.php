<?php
// 47

$name = "";
$address = "";
$username = "";
$email = "";
$website = "";
$phone = "";
$gender = "";
$course = "";
$errors = array();
$success_msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $raw_name = isset($_POST["name"]) ? trim((string)$_POST["name"]) : "";
    if ($raw_name === "") {
        $errors[] = "Name is required.";
    } else {
        $name = $raw_name;
        if (!preg_match("/^[a-zA-Z ]*$/", $name)) {
            $errors[] = "Only letters and white space allowed in Name.";
        }
    }

    $raw_address = isset($_POST["address"]) ? trim((string)$_POST["address"]) : "";
    if ($raw_address === "") {
        $errors[] = "Address is required.";
    } else {
        $address = $raw_address;
    }

    $raw_username = isset($_POST["username"]) ? trim((string)$_POST["username"]) : "";
    if ($raw_username === "") {
        $errors[] = "Username is required.";
    } else {
        $username = $raw_username;
        if (!preg_match("/^[a-zA-Z0-9_]{4,20}$/", $username)) {
            $errors[] = "Username must be 4-20 characters and can only contain letters, numbers, and underscores.";
        }
    }

    $raw_email = isset($_POST["email"]) ? trim((string)$_POST["email"]) : "";
    if ($raw_email === "") {
        $errors[] = "Email is required.";
    } else {
        $email = $raw_email;
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Invalid email format.";
        }
    }

    $password = isset($_POST["password"]) ? (string)$_POST["password"] : "";
    if ($password === "") {
        $errors[] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters long.";
    }

    $raw_website = isset($_POST["website"]) ? trim((string)$_POST["website"]) : "";
    if ($raw_website !== "") {
        $website = $raw_website;
        if (!filter_var($website, FILTER_VALIDATE_URL)) {
            $errors[] = "Invalid website URL format.";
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

    $raw_gender = isset($_POST["gender"]) ? (string)$_POST["gender"] : "";
    if ($raw_gender === "") {
        $errors[] = "Gender selection is required.";
    } else {
        $gender = $raw_gender;
    }

    $raw_course = isset($_POST["course"]) ? (string)$_POST["course"] : "";
    if ($raw_course === "") {
        $errors[] = "Course selection is required.";
    } else {
        $course = $raw_course;
    }

    if (empty($errors)) {
        $success_msg = "Registration successful! All server-side validations passed.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Registration Form with Validation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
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
        input[type="text"], input[type="password"], select, textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        textarea {
            resize: vertical;
            height: 60px;
        }
        input[type="submit"] {
            padding: 10px 20px;
            background-color: #2980b9;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        input[type="submit"]:hover {
            background-color: #1f6391;
        }
        .error-box {
            background-color: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 15px;
            border: 1px solid #f5c6cb;
        }
        .success-box {
            background-color: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 15px;
            border: 1px solid #c3e6cb;
        }
        .result-box {
            background-color: #e2e3e5;
            padding: 15px;
            border-radius: 4px;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>User Registration Form</h2>

    <?php if (!empty($errors)): ?>
        <div class="error-box">
            <b>Please correct the following errors:</b>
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
            <label>Name:</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>">
        </div>

        <div class="form-group">
            <label>Address:</label>
            <textarea name="address"><?php echo htmlspecialchars($address, ENT_QUOTES, 'UTF-8'); ?></textarea>
        </div>

        <div class="form-group">
            <label>Username:</label>
            <input type="text" name="username" value="<?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?>">
        </div>

        <div class="form-group">
            <label>Email:</label>
            <input type="text" name="email" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>">
        </div>

        <div class="form-group">
            <label>Password:</label>
            <input type="password" name="password">
        </div>

        <div class="form-group">
            <label>Website (Optional):</label>
            <input type="text" name="website" value="<?php echo htmlspecialchars($website, ENT_QUOTES, 'UTF-8'); ?>">
        </div>

        <div class="form-group">
            <label>Phone (10 digits):</label>
            <input type="text" name="phone" value="<?php echo htmlspecialchars($phone, ENT_QUOTES, 'UTF-8'); ?>">
        </div>

        <div class="form-group">
            <label>Gender:</label>
            <input type="radio" name="gender" value="Male" <?php if ($gender === 'Male') echo 'checked'; ?>> Male
            <input type="radio" name="gender" value="Female" <?php if ($gender === 'Female') echo 'checked'; ?>> Female
            <input type="radio" name="gender" value="Other" <?php if ($gender === 'Other') echo 'checked'; ?>> Other
        </div>

        <div class="form-group">
            <label>Course:</label>
            <select name="course">
                <option value="">--Select Course--</option>
                <option value="BIM" <?php if ($course === 'BIM') echo 'selected'; ?>>BIM</option>
                <option value="BBA" <?php if ($course === 'BBA') echo 'selected'; ?>>BBA</option>
                <option value="BSc CSIT" <?php if ($course === 'BSc CSIT') echo 'selected'; ?>>BSc CSIT</option>
                <option value="BCA" <?php if ($course === 'BCA') echo 'selected'; ?>>BCA</option>
            </select>
        </div>

        <input type="submit" value="Register">
    </form>

    <?php if ($_SERVER["REQUEST_METHOD"] === "POST" && empty($errors)): ?>
        <div class="result-box">
            <h3>Successfully Registered Data:</h3>
            <p><b>Name:</b> <?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></p>
            <p><b>Address:</b> <?php echo htmlspecialchars($address, ENT_QUOTES, 'UTF-8'); ?></p>
            <p><b>Username:</b> <?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?></p>
            <p><b>Email:</b> <?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?></p>
            <p><b>Website:</b> <?php echo htmlspecialchars($website !== "" ? $website : 'N/A', ENT_QUOTES, 'UTF-8'); ?></p>
            <p><b>Phone:</b> <?php echo htmlspecialchars($phone, ENT_QUOTES, 'UTF-8'); ?></p>
            <p><b>Gender:</b> <?php echo htmlspecialchars($gender, ENT_QUOTES, 'UTF-8'); ?></p>
            <p><b>Course:</b> <?php echo htmlspecialchars($course, ENT_QUOTES, 'UTF-8'); ?></p>
        </div>
    <?php endif; ?>
</div>

</body>
</html>