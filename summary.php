<?php
session_start();

$area1_total = $_SESSION['area1_total_score'] ?? 0;
$area2_total = $_SESSION['area2_total_score'] ?? 0;
$area3_total = $_SESSION['area3_total_score'] ?? 0;

$grand_total = $area1_total + $area2_total + $area3_total;

// Clear session variables after displaying, if desired
// unset($_SESSION['area1_total_score']);
// unset($_SESSION['area2_total_score']);
// unset($_SESSION['area3_total_score']);
// unset($_SESSION['survey_submitted_area1']);
// unset($_SESSION['survey_submitted_area2']);
// unset($_SESSION['survey_submitted_area3']);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Evaluation Summary</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f6f8fa;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            max-width: 600px;
            background: #fff;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.07);
            text-align: center;
        }
        h2 {
            color: #2d3a4a;
            margin-bottom: 20px;
        }
        .total-section {
            background: #eaf3ff;
            border-left: 4px solid #186098;
            padding: 15px 20px;
            margin-bottom: 15px;
            border-radius: 8px;
            text-align: left;
        }
        .total-section p {
            margin: 5px 0;
            font-size: 1.1rem;
            color: #3b4a5a;
        }
        .grand-total {
            background: linear-gradient(90deg, #186098 60%, #124C7A 100%);
            color: #fff;
            padding: 20px;
            border-radius: 8px;
            margin-top: 30px;
        }
        .grand-total h3 {
            margin: 0;
            font-size: 1.5rem;
        }
        .grand-total p {
            margin: 5px 0 0;
            font-size: 1.8rem;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Faculty Evaluation Summary</h2>

        <div class="total-section">
            <p><strong>A. Professional Development:</strong> <?php echo $area1_total; ?> points</p>
        </div>

        <div class="total-section">
            <p><strong>B. Teaching Competence:</strong> <?php echo $area2_total; ?> points</p>
        </div>

        <div class="total-section">
            <p><strong>C. Community Service:</strong> <?php echo $area3_total; ?> points</p>
        </div>

        <div class="grand-total">
            <h3>Grand Total Score</h3>
            <p><?php echo $grand_total; ?> / 300</p>
        </div>
    </div>
</body>
</html>