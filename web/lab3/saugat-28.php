<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>String Processing &amp; Palindrome Check</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background-color: #f9f9f9;
            color: #333;
        }
        h2 {
            color: #2c3e50;
        }
        form {
            background: #fff;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            max-width: 500px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        label {
            font-weight: bold;
            display: block;
            margin-top: 10px;
        }
        input[type="text"], input[type="email"] {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        input[type="submit"] {
            margin-top: 15px;
            background-color: #007bff;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #0056b3;
        }
        .results {
            background: #fff;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            max-width: 500px;
            margin-top: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
            font-size: 14px;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        hr {
            border: 0;
            border-top: 1px solid #eee;
            margin: 15px 0;
        }
    </style>
</head>
<body>

    <h2>User Input Processing Form</h2>

    <form method="POST" action="">
        <label>Full Name:</label>
        <input type="text" name="name" value="<?php echo isset($_POST['name']) ? htmlspecialchars((string)$_POST['name'], ENT_QUOTES, 'UTF-8') : '  Saugat Wagle  '; ?>" required>

        <label>Email Address:</label>
        <input type="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars((string)$_POST['email'], ENT_QUOTES, 'UTF-8') : '  saugatwagle0@gmail.com  '; ?>" required>

        <label>Sentence (Palindrome Example):</label>
        <input type="text" name="sentence" value="<?php echo isset($_POST['sentence']) ? htmlspecialchars((string)$_POST['sentence'], ENT_QUOTES, 'UTF-8') : '  A man, a plan, a canal: Panama  '; ?>" required>

        <input type="submit" name="submit" value="Process Data">
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
        $orig_name = (string)($_POST['name'] ?? '');
        $orig_email = (string)($_POST['email'] ?? '');
        $orig_sentence = (string)($_POST['sentence'] ?? '');

        $clean_name = trim($orig_name);
        $clean_email = trim($orig_email);
        $clean_sentence = trim($orig_sentence);

        $processed_name = ucwords(strtolower($clean_name));
        $processed_email = strtolower($clean_email);
        $word_count = str_word_count($clean_sentence);

        $alpha_numeric_only = strtolower((string)preg_replace("/[^A-Za-z0-9]/", "", $clean_sentence));
        $is_palindrome = (strlen($alpha_numeric_only) > 0) && ($alpha_numeric_only === strrev($alpha_numeric_only));

        echo '<div class="results">';
        echo "<h3>Processing Results:</h3>";

        echo "<table>";
        echo "<tr><th>Field</th><th>Original Value</th><th>Processed Value</th></tr>";

        echo "<tr>";
        echo "<td><strong>Name</strong><br><small>Proper Case &amp; Trimmed</small></td>";
        echo "<td>" . htmlspecialchars($orig_name, ENT_QUOTES, 'UTF-8') . "</td>";
        echo "<td>" . htmlspecialchars($processed_name, ENT_QUOTES, 'UTF-8') . "</td>";
        echo "</tr>";

        echo "<tr>";
        echo "<td><strong>Email</strong><br><small>Lowercase &amp; Trimmed</small></td>";
        echo "<td>" . htmlspecialchars($orig_email, ENT_QUOTES, 'UTF-8') . "</td>";
        echo "<td>" . htmlspecialchars($processed_email, ENT_QUOTES, 'UTF-8') . "</td>";
        echo "</tr>";

        echo "<tr>";
        echo "<td><strong>Sentence</strong><br><small>Trimmed</small></td>";
        echo "<td>" . htmlspecialchars($orig_sentence, ENT_QUOTES, 'UTF-8') . "</td>";
        echo "<td>" . htmlspecialchars($clean_sentence, ENT_QUOTES, 'UTF-8') . "</td>";
        echo "</tr>";

        echo "</table>";

        echo "<hr>";
        echo "<h4>Additional Sentence Analysis:</h4>";
        echo "<b>Word Count (str_word_count):</b> " . htmlspecialchars((string)$word_count, ENT_QUOTES, 'UTF-8') . " words<br>";
        echo "<b>Palindrome Check:</b> ";
        if ($is_palindrome) {
            echo "<span style='color: green; font-weight: bold;'>Yes, the sentence is a palindrome!</span>";
        } else {
            echo "<span style='color: red; font-weight: bold;'>No, the sentence is not a palindrome.</span>";
        }

        echo '</div>';
    }
    ?>

</body>
</html>