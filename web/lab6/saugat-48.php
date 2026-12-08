<?php
// 48

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_FILES["cv"]) && (int)$_FILES["cv"]["error"] === UPLOAD_ERR_OK) {
        $file_name = (string)$_FILES["cv"]["name"];
        $file_tmp = (string)$_FILES["cv"]["tmp_name"];
        $file_size = (int)$_FILES["cv"]["size"];

        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_extensions = array("pdf", "doc", "docx");
        $max_size = 1048576;

        if (!in_array($file_ext, $allowed_extensions, true)) {
            $error = "Invalid file type. Only PDF, DOC, and DOCX files are allowed.";
        } elseif ($file_size > $max_size) {
            $error = "File size exceeds 1 MB limit. Please upload a smaller file.";
        } else {
            $upload_dir = "uploads/";
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0775, true);
            }

            $new_filename = "cv_" . uniqid("", true) . "." . $file_ext;
            $destination = $upload_dir . $new_filename;

            if (move_uploaded_file($file_tmp, $destination)) {
                $message = "CV uploaded successfully! File Name: " . $file_name;
            } else {
                $error = "Error: Failed to move the uploaded file.";
            }
        }
    } else {
        $error = "Please select a file to upload or check for upload errors.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CV Upload System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 500px;
            margin: 40px auto;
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
            margin-bottom: 8px;
            font-weight: bold;
        }
        input[type="file"] {
            margin-bottom: 10px;
        }
        input[type="submit"] {
            padding: 10px 18px;
            background-color: #2980b9;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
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
        .note {
            font-size: 13px;
            color: #666;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Upload Your CV</h2>
    <p class="note">Formats accepted: <b>PDF, DOC, DOCX</b> | Maximum Size: <b>1 MB</b></p>

    <?php if ($error !== ""): ?>
        <div class="error-box"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <?php if ($message !== ""): ?>
        <div class="success-box"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <form method="POST" action="" enctype="multipart/form-data">
        <div class="form-group">
            <label>Select CV File:</label>
            <input type="file" name="cv" required>
        </div>
        <input type="submit" value="Upload CV">
    </form>
</div>

</body>
</html>