<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>String Functions Demonstration</title>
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
        input[type="text"] {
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
        hr {
            border: 0;
            border-top: 1px solid #eee;
            margin: 20px 0;
        }
    </style>
</head>
<body>

    <h2>PHP String Functions Form</h2>

    <form method="POST" action="">
        <label>Enter a sentence:</label>
        <input type="text" name="sentence" value="<?php echo isset($_POST['sentence']) ? htmlspecialchars((string)$_POST['sentence'], ENT_QUOTES, 'UTF-8') : ''; ?>" required>

        <label>Word to find position for:</label>
        <input type="text" name="search_word" value="<?php echo isset($_POST['search_word']) ? htmlspecialchars((string)$_POST['search_word'], ENT_QUOTES, 'UTF-8') : ''; ?>">

        <label>Word to replace:</label>
        <input type="text" name="find_word" value="<?php echo isset($_POST['find_word']) ? htmlspecialchars((string)$_POST['find_word'], ENT_QUOTES, 'UTF-8') : ''; ?>">

        <label>Replace with:</label>
        <input type="text" name="replace_word" value="<?php echo isset($_POST['replace_word']) ? htmlspecialchars((string)$_POST['replace_word'], ENT_QUOTES, 'UTF-8') : ''; ?>">

        <input type="submit" name="submit" value="Process String">
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
        $sentence = (string)($_POST['sentence'] ?? '');
        $search_word = (string)($_POST['search_word'] ?? '');
        $find_word = (string)($_POST['find_word'] ?? '');
        $replace_word = (string)($_POST['replace_word'] ?? '');

        echo '<div class="results">';
        echo "<h3>Results:</h3>";
        echo "<b>Original Sentence:</b> " . htmlspecialchars($sentence, ENT_QUOTES, 'UTF-8') . "<br><hr>";

        // 1. Number of characters
        echo "<b>Number of characters (strlen):</b> " . htmlspecialchars((string)strlen($sentence), ENT_QUOTES, 'UTF-8') . "<br>";

        // 2. Number of words
        echo "<b>Number of words (str_word_count):</b> " . htmlspecialchars((string)str_word_count($sentence), ENT_QUOTES, 'UTF-8') . "<br>";

        // 3. Uppercase version
        echo "<b>Uppercase (strtoupper):</b> " . htmlspecialchars(strtoupper($sentence), ENT_QUOTES, 'UTF-8') . "<br>";

        // 4. Lowercase version
        echo "<b>Lowercase (strtolower):</b> " . htmlspecialchars(strtolower($sentence), ENT_QUOTES, 'UTF-8') . "<br>";

        // 5. Reversed string
        echo "<b>Reversed string (strrev):</b> " . htmlspecialchars(strrev($sentence), ENT_QUOTES, 'UTF-8') . "<br>";

        // 6. Trimmed string
        echo "<b>Trimmed string (trim):</b> '" . htmlspecialchars(trim($sentence), ENT_QUOTES, 'UTF-8') . "'<br>";

        // 7. Position of a specified word
        if ($search_word !== '') {
            $position = strpos($sentence, $search_word);
            if ($position !== false) {
                echo "<b>Position of '" . htmlspecialchars($search_word, ENT_QUOTES, 'UTF-8') . "' (strpos):</b> Index " . htmlspecialchars((string)$position, ENT_QUOTES, 'UTF-8') . "<br>";
            } else {
                echo "<b>Position of '" . htmlspecialchars($search_word, ENT_QUOTES, 'UTF-8') . "':</b> Word not found in the sentence.<br>";
            }
        }

        // 8. Replacing a specified word with another word
        if ($find_word !== '') {
            $modified_sentence = str_replace($find_word, $replace_word, $sentence);
            echo "<b>After replacement (str_replace):</b> " . htmlspecialchars($modified_sentence, ENT_QUOTES, 'UTF-8') . "<br>";
        }

        echo '</div>';
    }
    ?>

</body>
</html>