<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Comprehensive String &amp; Student Array Operations</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background-color: #f9f9f9;
            color: #333;
        }
        h2, h3 {
            color: #2c3e50;
        }
        form {
            background: #fff;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            max-width: 600px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            margin-bottom: 25px;
        }
        label {
            font-weight: bold;
            display: block;
            margin-top: 12px;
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
            max-width: 600px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            margin-bottom: 15px;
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

    <h2>Comprehensive String and Student Data Processor</h2>

    <form method="POST" action="">
        <label>Enter a Sentence:</label>
        <input type="text" name="sentence" value="<?php echo isset($_POST['sentence']) ? htmlspecialchars((string)$_POST['sentence'], ENT_QUOTES, 'UTF-8') : 'Learning PHP programming is fun and exciting'; ?>" required>

        <label>Student Names (comma-separated):</label>
        <input type="text" name="names" value="<?php echo isset($_POST['names']) ? htmlspecialchars((string)$_POST['names'], ENT_QUOTES, 'UTF-8') : 'sandhya, raj, devi, nani, sajina'; ?>" required>

        <label>Student Marks (comma-separated, corresponding to names):</label>
        <input type="text" name="marks" value="<?php echo isset($_POST['marks']) ? htmlspecialchars((string)$_POST['marks'], ENT_QUOTES, 'UTF-8') : '85, 92, 78, 90, 88'; ?>" required>

        <input type="submit" name="submit" value="Process Sentence &amp; Student Data">
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
        $sentence = trim((string)(isset($_POST['sentence']) ? $_POST['sentence'] : ''));
        $names_input = trim((string)(isset($_POST['names']) ? $_POST['names'] : ''));
        $marks_input = trim((string)(isset($_POST['marks']) ? $_POST['marks'] : ''));

        $raw_students = explode(',', $names_input);
        $students = array();
        foreach ($raw_students as $raw_student) {
            $trimmed_student = trim($raw_student);
            if ($trimmed_student !== '') {
                $students[] = $trimmed_student;
            }
        }

        $raw_marks = explode(',', $marks_input);
        $marks = array();
        foreach ($raw_marks as $raw_mark) {
            $trimmed_mark = trim($raw_mark);
            if ($trimmed_mark !== '') {
                $marks[] = (int)$trimmed_mark;
            }
        }

        echo '<div class="results">';
        echo "<h3>Processing Results:</h3>";

        echo "<h4>A. Sentence String Processing</h4>";
        echo "<b>Original Sentence:</b> " . htmlspecialchars($sentence, ENT_QUOTES, 'UTF-8') . "<br>";
        echo "<b>Character Count (strlen):</b> " . htmlspecialchars((string)strlen($sentence), ENT_QUOTES, 'UTF-8') . "<br>";
        echo "<b>Word Count (str_word_count):</b> " . htmlspecialchars((string)str_word_count($sentence), ENT_QUOTES, 'UTF-8') . "<br>";
        echo "<b>Uppercase (strtoupper):</b> " . htmlspecialchars(strtoupper($sentence), ENT_QUOTES, 'UTF-8') . "<br>";
        echo "<b>Lowercase (strtolower):</b> " . htmlspecialchars(strtolower($sentence), ENT_QUOTES, 'UTF-8') . "<br>";
        echo "<b>Proper Case (ucwords):</b> " . htmlspecialchars(ucwords(strtolower($sentence)), ENT_QUOTES, 'UTF-8') . "<br>";
        echo "<b>Reversed Sentence (strrev):</b> " . htmlspecialchars(strrev($sentence), ENT_QUOTES, 'UTF-8') . "<br>";

        $search_term = "PHP";
        $pos = strpos($sentence, $search_term);
        if ($pos !== false) {
            echo "<b>Search ('" . htmlspecialchars($search_term, ENT_QUOTES, 'UTF-8') . "'):</b> Found at index " . htmlspecialchars((string)$pos, ENT_QUOTES, 'UTF-8') . "<br>";
        } else {
            echo "<b>Search ('" . htmlspecialchars($search_term, ENT_QUOTES, 'UTF-8') . "'):</b> Not found in sentence<br>";
        }

        $replaced = str_replace("fun", "powerful", $sentence);
        echo "<b>Replacement ('fun' to 'powerful'):</b> " . htmlspecialchars($replaced, ENT_QUOTES, 'UTF-8') . "<br>";

        echo "<hr>";

        echo "<h4>B. Student Data Array Processing</h4>";

        $total_students = count($students);
        echo "<b>Total Number of Students (count):</b> " . htmlspecialchars((string)$total_students, ENT_QUOTES, 'UTF-8') . "<br>";

        if ($total_students > 0) {
            $target_student = $students[0];
            if (in_array($target_student, $students, true)) {
                $key = array_search($target_student, $students, true);
                echo "<b>Search:</b> Student '<b>" . htmlspecialchars($target_student, ENT_QUOTES, 'UTF-8') . "</b>' found at index " . htmlspecialchars((string)$key, ENT_QUOTES, 'UTF-8') . ".<br>";
            }
        }

        $pushed_students = $students;
        $pushed_marks = $marks;
        array_push($pushed_students, 'samina');
        array_push($pushed_marks, 95);
        echo "<b>After Adding Element (array_push):</b> Added 'samina' and 95 marks. Total students now: " . htmlspecialchars((string)count($pushed_students), ENT_QUOTES, 'UTF-8') . "<br>";

        $popped_students = $pushed_students;
        $popped_marks = $pushed_marks;
        array_pop($popped_students);
        array_pop($popped_marks);
        echo "<b>After Removing Element (array_pop):</b> Removed last element. Total students back to: " . htmlspecialchars((string)count($popped_students), ENT_QUOTES, 'UTF-8') . "<br>";

        if (count($students) === count($marks) && count($students) > 0) {
            $combined = array_combine($students, $marks);
            if (is_array($combined)) {
                asort($combined);
                echo "<br><b>Student Records (Sorted by Marks - Ascending using asort):</b>";
                echo "<table>";
                echo "<tr><th>Student Name</th><th>Marks</th></tr>";
                foreach ($combined as $name => $mark) {
                    echo "<tr><td>" . htmlspecialchars(ucfirst((string)$name), ENT_QUOTES, 'UTF-8') . "</td><td>" . htmlspecialchars((string)$mark, ENT_QUOTES, 'UTF-8') . "</td></tr>";
                }
                echo "</table>";
            }
        } elseif (count($students) > 0 || count($marks) > 0) {
            echo "<p style=\"color:red;\">Student names and marks count do not match; skipping combined table.</p>";
        }

        $total_marks = array_sum($marks);
        $average_marks = $total_students > 0 ? ($total_marks / $total_students) : 0;

        echo "<b>Total Marks (array_sum):</b> " . htmlspecialchars((string)$total_marks, ENT_QUOTES, 'UTF-8') . "<br>";
        echo "<b>Average Marks:</b> " . htmlspecialchars(number_format($average_marks, 2), ENT_QUOTES, 'UTF-8') . "<br>";

        echo '</div>';
    }
    ?>

</body>
</html>