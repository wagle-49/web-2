<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Information</title>
    <style>
        table {
            width: 60%;
            border-collapse: collapse;
            margin: 30px auto;
            font-family: Arial, sans-serif;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px 16px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: black;
            color: white;
            text-transform: uppercase;
            font-size: 14px;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
    </style>
</head>
<body>

<?php
$info = [
    'Name' => 'Saugat Wagle',
    'Address' => 'Kathmandu',
    'Email' => 'saugatwagle0@gmail.com',
    'Phone' => '98********',
    'Website' => 'www.wagle.com'
];
?>

<table>
    <tr>
        <th>Attribute</th>
        <th>Details</th>
    </tr>
    <?php foreach ($info as $key => $value): ?>
        <?php $safeValue = htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); ?>
        <tr>
            <td><strong><?php echo htmlspecialchars(ucfirst((string)$key), ENT_QUOTES, 'UTF-8'); ?></strong></td>
            <td>
                <?php
                if ($key === 'Email') {
                    echo '<a href="mailto:' . $safeValue . '">' . $safeValue . '</a>';
                } elseif ($key === 'Website') {
                    echo '<a href="https://' . $safeValue . '" target="_blank" rel="noopener noreferrer">' . $safeValue . '</a>';
                } else {
                    echo $safeValue;
                }
                ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>