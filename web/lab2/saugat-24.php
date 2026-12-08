<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Mark Sheet</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 20px;
        }
        .marksheet {
            width: 700px;
            margin: 20px auto;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        .student-info {
            margin-bottom: 20px;
            font-size: 16px;
            line-height: 1.6;
        }
        .student-info span {
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            padding: 12px 15px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: #007bff;
            color: white;
            text-transform: uppercase;
            font-size: 13px;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .summary {
            background-color: #f1f8ff;
            font-weight: bold;
        }
        .result-pass {
            color: #28a745;
            font-weight: bold;
        }
        .result-fail {
            color: #dc3545;
            font-weight: bold;
        }
    </style>
</head>
<body>

<?php
$student = [
    'name' => 'Saugat Wagle',
    'roll_no' => '24',
    'class' => 'BHM 8th sem',
    'marks' => [
        'BHM 328 Legal Environment for Hospitality' => 85,
        'BHM 329 Entrepreneurship for Hospitality' => 81,
        'MGT 312 Strategic Management' => 80,
        'MGT 313 Organization Behavior' => 88,
        'SOC 202 Nepalese Society and Politics' => 85
    ]
];

$total_subjects = count($student['marks']);
$max_marks_per_subject = 100;
$total_full_marks = $total_subjects * $max_marks_per_subject;

$obtained_marks = array_sum($student['marks']);
$percentage = $total_full_marks > 0 ? ($obtained_marks / $total_full_marks) * 100 : 0;

$pass_threshold = 40;
$passed = true;
foreach ($student['marks'] as $mark) {
    if ($mark < $pass_threshold) {
        $passed = false;
        break;
    }
}

if (!$passed) {
    $status_label = 'FAIL';
    $status_class = 'result-fail';
} else {
    $status_class = 'result-pass';
    if ($percentage >= 80) {
        $status_label = 'Distinction';
    } elseif ($percentage >= 60) {
        $status_label = 'First Division';
    } elseif ($percentage >= 50) {
        $status_label = 'Second Division';
    } else {
        $status_label = 'Pass';
    }
}
?>

<div class="marksheet">
    <h2>Student Mark Sheet</h2>

    <div class="student-info">
        <p><span>Student Name:</span> <?php echo htmlspecialchars((string)$student['name'], ENT_QUOTES, 'UTF-8'); ?></p>
        <p><span>Roll No:</span> <?php echo htmlspecialchars((string)$student['roll_no'], ENT_QUOTES, 'UTF-8'); ?></p>
        <p><span>Class:</span> <?php echo htmlspecialchars((string)$student['class'], ENT_QUOTES, 'UTF-8'); ?></p>
    </div>

    <table>
        <tr>
            <th>Subjects</th>
            <th>Full Marks</th>
            <th>Obtained Marks</th>
        </tr>
        <?php foreach ($student['marks'] as $subject => $mark): ?>
            <tr>
                <td><?php echo htmlspecialchars((string)$subject, ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars((string)$max_marks_per_subject, ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars((string)$mark, ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>
        <?php endforeach; ?>

        <tr class="summary">
            <td>Total</td>
            <td><?php echo htmlspecialchars((string)$total_full_marks, ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars((string)$obtained_marks, ENT_QUOTES, 'UTF-8'); ?></td>
        </tr>
        <tr class="summary">
            <td>Percentage</td>
            <td colspan="2"><?php echo htmlspecialchars(number_format($percentage, 2) . '%', ENT_QUOTES, 'UTF-8'); ?></td>
        </tr>
        <tr class="summary">
            <td>Result / Division</td>
            <td colspan="2"><span class="<?php echo htmlspecialchars($status_class, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($status_label, ENT_QUOTES, 'UTF-8'); ?></span></td>
        </tr>
    </table>
</div>

</body>
</html>