<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>String Operations and Email Parsing</title>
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
        input[type="text"], input[type="number"], input[type="email"] {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .row {
            display: flex;
            gap: 10px;
        }
        .row > div {
            flex: 1;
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
        hr {
            border: 0;
            border-top: 1px solid #eee;
            margin: 15px 0;
        }
    </style>
</head>
<body>

    <h2>String &amp; Email Operations Form</h2>

    <form method="POST" action="">
        <label>String 1:</label>
        <input type="text" name="str1" value="<?php echo isset($_POST['str1']) ? htmlspecialchars((string)$_POST['str1'], ENT_QUOTES, 'UTF-8') : 'Hello World'; ?>" required>

        <label>String 2 (for comparison):</label>
        <input type="text" name="str2" value="<?php echo isset($_POST['str2']) ? htmlspecialchars((string)$_POST['str2'], ENT_QUOTES, 'UTF-8') : 'Hello PHP'; ?>" required>

        <label>Substring to search (in String 1):</label>
        <input type="text" name="search_sub" value="<?php echo isset($_POST['search_sub']) ? htmlspecialchars((string)$_POST['search_sub'], ENT_QUOTES, 'UTF-8') : 'World'; ?>">

        <div class="row">
            <div>
                <label>Extraction Start Index:</label>
                <input type="number" name="start_pos" value="<?php echo isset($_POST['start_pos']) ? htmlspecialchars((string)(int)$_POST['start_pos'], ENT_QUOTES, 'UTF-8') : '0'; ?>">
            </div>
            <div>
                <label>Extraction Length:</label>
                <input type="number" name="length" value="<?php echo isset($_POST['length']) ? htmlspecialchars((string)(int)$_POST['length'], ENT_QUOTES, 'UTF-8') : '5'; ?>">
            </div>
        </div>

        <label>Email Address:</label>
        <input type="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars((string)$_POST['email'], ENT_QUOTES, 'UTF-8') : 'user@example.com'; ?>" required>

        <input type="submit" name="submit" value="Process Data">
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
        $str1 = (string)($_POST['str1'] ?? '');
        $str2 = (string)($_POST['str2'] ?? '');
        $search_sub = (string)($_POST['search_sub'] ?? '');
        $start_pos = (int)($_POST['start_pos'] ?? 0);
        $length = (int)($_POST['length'] ?? 0);
        $email = trim((string)($_POST['email'] ?? ''));

        echo '<div class="results">';
        echo "<h3>Results:</h3>";

        // 1. Compare two strings
        $cmp = strcmp($str1, $str2);
        echo "<b>String Comparison (strcmp):</b> ";
        if ($cmp === 0) {
            echo "String 1 and String 2 are identical.<br>";
        } elseif ($cmp > 0) {
            echo "String 1 is greater than String 2.<br>";
        } else {
            echo "String 1 is less than String 2.<br>";
        }
        echo "<hr>";

        // 2. Search for a specified substring
        if ($search_sub !== '') {
            $search_result = strstr($str1, $search_sub);
            if ($search_result !== false) {
                echo "<b>Substring Search (strstr):</b> Found '" . htmlspecialchars($search_sub, ENT_QUOTES, 'UTF-8') . "' yielding '" . htmlspecialchars($search_result, ENT_QUOTES, 'UTF-8') . "'<br>";
            } else {
                echo "<b>Substring Search (strstr):</b> Substring '" . htmlspecialchars($search_sub, ENT_QUOTES, 'UTF-8') . "' not found in String 1.<br>";
            }
            echo "<hr>";
        }

        // 3. Extract a substring
        $extracted = substr($str1, $start_pos, $length);
        echo "<b>Substring Extraction (substr):</b> Extracted from index " . htmlspecialchars((string)$start_pos, ENT_QUOTES, 'UTF-8') . " with length " . htmlspecialchars((string)$length, ENT_QUOTES, 'UTF-8') . " -&gt; '<b>" . htmlspecialchars($extracted, ENT_QUOTES, 'UTF-8') . "</b>'<br>";
        echo "<hr>";

        // 4. Separate username and domain from email
        if ($email !== '' && strpos($email, '@') !== false && filter_var($email, FILTER_VALIDATE_EMAIL) !== false) {
            list($username, $domain) = explode('@', $email, 2);
            echo "<b>Email Parsing (explode):</b><br>";
            echo "&nbsp;&nbsp;- Username: <b>" . htmlspecialchars($username, ENT_QUOTES, 'UTF-8') . "</b><br>";
            echo "&nbsp;&nbsp;- Domain: <b>" . htmlspecialchars($domain, ENT_QUOTES, 'UTF-8') . "</b><br>";
        } else {
            echo "<b>Email Parsing:</b> Invalid email format provided.<br>";
        }

        echo '</div>';
    }
    ?>

</body>
</html>