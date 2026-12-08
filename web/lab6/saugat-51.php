<?php
// 51

$taxable_income = "";
$slab_breakdown = array();
$total_tax = 0.0;
$net_income = 0.0;
$income = 0.0;
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $raw_income = isset($_POST["taxable_income"]) ? trim((string)$_POST["taxable_income"]) : "";
    if ($raw_income === "") {
        $error = "Please enter your annual taxable income.";
    } else {
        $taxable_income = $raw_income;
        if (!is_numeric($taxable_income) || (float)$taxable_income < 0) {
            $error = "Please enter a valid positive numeric value for taxable income.";
        } else {
            $income = (float)$taxable_income;
            $remaining_income = $income;

            $slabs = array(
                array("limit" => 1000000, "rate" => 0.01, "name" => "First Rs. 10,00,000 (1%)"),
                array("limit" => 500000,  "rate" => 0.10, "name" => "Next Rs. 5,00,000 (10%)"),
                array("limit" => 1000000, "rate" => 0.20, "name" => "Next Rs. 10,00,000 (20%)"),
                array("limit" => 1500000, "rate" => 0.27, "name" => "Next Rs. 15,00,000 (27%)"),
                array("limit" => INF,     "rate" => 0.29, "name" => "Above Rs. 40,00,000 (29%)")
            );

            foreach ($slabs as $slab) {
                if ($remaining_income <= 0) {
                    break;
                }

                $taxable_in_slab = ($slab["limit"] === INF) ? $remaining_income : min($remaining_income, $slab["limit"]);
                $tax_for_slab = $taxable_in_slab * $slab["rate"];

                $total_tax += $tax_for_slab;
                $remaining_income -= $taxable_in_slab;

                $slab_breakdown[] = array(
                    "slab" => $slab["name"],
                    "taxable_amount" => $taxable_in_slab,
                    "rate" => ($slab["rate"] * 100) . "%",
                    "tax" => $tax_for_slab
                );
            }

            $net_income = $income - $total_tax;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Nepal Income Tax Calculator (FY 2083/84)</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 650px;
            margin: 30px auto;
            background-color: #f4f6f9;
            color: #333;
            padding: 10px;
        }
        h2, h3 {
            color: #2c3e50;
            text-align: center;
        }
        .card {
            background: #ffffff;
            padding: 25px;
            border-radius: 6px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"] {
            width: 100%;
            padding: 9px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        input[type="submit"] {
            width: 100%;
            padding: 10px;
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
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
            border: 1px solid #f5c6cb;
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
        }
        th {
            background-color: #eaeaea;
        }
        .summary-box {
            background-color: #e9f7ef;
            border: 1px solid #d4edda;
            padding: 15px;
            border-radius: 4px;
            margin-top: 15px;
        }
        .summary-box p {
            margin: 6px 0;
            font-size: 15px;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Income Tax Calculator</h2>
    <h3>Nepal Government Rates (FY 2083/84)</h3>

    <?php if ($error !== ""): ?>
        <div class="error-box"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label>Enter Annual Taxable Income (Rs.):</label>
            <input type="text" name="taxable_income" value="<?php echo htmlspecialchars($taxable_income, ENT_QUOTES, 'UTF-8'); ?>" placeholder="e.g. 1200000" required>
        </div>
        <input type="submit" value="Calculate Tax">
    </form>
</div>

<?php if ($_SERVER["REQUEST_METHOD"] === "POST" && $error === ""): ?>
<div class="card">
    <h3>Tax Calculation Report</h3>

    <p><b>Annual Taxable Income:</b> Rs. <?php echo htmlspecialchars(number_format($income, 2), ENT_QUOTES, 'UTF-8'); ?></p>

    <h4>Slab-wise Breakdown:</h4>
    <table>
        <tr>
            <th>Income Slab</th>
            <th>Taxable Slice (Rs.)</th>
            <th>Rate</th>
            <th>Tax Amount (Rs.)</th>
        </tr>
        <?php foreach ($slab_breakdown as $slab): ?>
        <tr>
            <td><?php echo htmlspecialchars((string)$slab["slab"], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars(number_format((float)$slab["taxable_amount"], 2), ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars((string)$slab["rate"], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars(number_format((float)$slab["tax"], 2), ENT_QUOTES, 'UTF-8'); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <div class="summary-box">
        <p><b>Total Tax Payable:</b> Rs. <?php echo htmlspecialchars(number_format($total_tax, 2), ENT_QUOTES, 'UTF-8'); ?></p>
        <p><b>Net Income After Tax:</b> Rs. <?php echo htmlspecialchars(number_format($net_income, 2), ENT_QUOTES, 'UTF-8'); ?></p>
    </div>
</div>
<?php endif; ?>

</body>
</html>