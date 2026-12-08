<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Word Frequency Counter</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            color: #333;
        }
        form {
            background: #f9f9f9;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            max-width: 500px;
        }
        input[type="text"] {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            box-sizing: border-box;
        }
        input[type="submit"] {
            margin-top: 10px;
            padding: 8px 15px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        table {
            border-collapse: collapse;
            width: 500px;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
    </style>
</head>
<body>

    <h2>Word Frequency Counter Program</h2>

    <form method="POST" action="">
        <label><b>Enter a sentence:</b></label><br>
        <input type="text" name="sentence" value="<?php echo isset($_POST['sentence']) ? htmlspecialchars((string)$_POST['sentence'], ENT_QUOTES, 'UTF-8') : 'PHP is fun and learning PHP is easy and fun'; ?>" required><br>
        <input type="submit" name="submit" value="Analyze Sentence">
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
        $sentence = trim((string)($_POST['sentence'] ?? ''));

        $cleaned_sentence = strtolower((string)preg_replace("/[^\w\s]/", "", $sentence));
        $tokens = preg_split('/\s+/', $cleaned_sentence);
        $words_array = array();

        if (is_array($tokens)) {
            foreach ($tokens as $token) {
                $trimmed_token = trim($token);
                if ($trimmed_token !== '') {
                    $words_array[] = $trimmed_token;
                }
            }
        }

        $total_words = count($words_array);
        $word_frequencies = !empty($words_array) ? array_count_values($words_array) : array();

        echo "<h3>Analysis Results:</h3>";
        echo "<b>Original Sentence:</b> " . htmlspecialchars($sentence, ENT_QUOTES, 'UTF-8') . "<br>";
        echo "<b>Total Number of Words:</b> <b>" . htmlspecialchars((string)$total_words, ENT_QUOTES, 'UTF-8') . "</b><br><br>";

        echo "<table>";
        echo "<tr><th>Word</th><th>Frequency</th></tr>";
        foreach ($word_frequencies as $word => $frequency) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars((string)$word, ENT_QUOTES, 'UTF-8') . "</td>";
            echo "<td>" . htmlspecialchars((string)$frequency, ENT_QUOTES, 'UTF-8') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    ?>

</body>
</html>