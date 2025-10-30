<?php
session_start();

// Check if all surveys are completed
if (!isset($_SESSION['survey1_submitted_and_total_shown']) || !$_SESSION['survey1_submitted_and_total_shown'] ||
    !isset($_SESSION['survey2_submitted_and_total_shown']) || !$_SESSION['survey2_submitted_and_total_shown'] ||
    !isset($_SESSION['survey3_submitted_and_total_shown']) || !$_SESSION['survey3_submitted_and_total_shown'])) {
    header("Location: survey1.php");
    exit();
}

// Retrieve total scores from session
$area1_total_score = $_SESSION['area1_total_score'] ?? 0;
$area2_total_score = $_SESSION['area2_total_score'] ?? 0;
$area3_total_score = $_SESSION['area3_total_score'] ?? 0;

$grand_total_score = $area1_total_score + $area2_total_score + $area3_total_score;

// Retrieve program and role from session
$program = $_SESSION['program'] ?? 'N/A';
$role = $_SESSION['role'] ?? 'N/A';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Survey Summary</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f6f8fa;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.07);
            width: 100%;
            max-width: 600px;
        }
        h1 {
            color: #2d3a4a;
            text-align: center;
            margin-bottom: 30px;
        }
        .score-card {
            background: #f8fafc;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .score-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid #e1e8f0;
        }
        .score-item:last-child {
            border-bottom: none;
        }
        .score-label {
            color: #3b4a5a;
            font-weight: 500;
        }
        .score-value {
            color: #186098;
            font-weight: 600;
            font-size: 1.1em;
        }
        .total-score {
            background: #e3efff;
            border-left: 4px solid #186098;
            margin-top: 20px;
        }
        .completion-message {
            text-align: center;
            color: #2e7d32;
            background: #e8f5e9;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .button-container {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }
        .button {
            flex: 1;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        .exit-button {
            background: #186098;
            color: white;
        }
        .exit-button:hover {
            background: #124C7A;
        }
        .logout-button {
            background: #dc3545;
            color: white;
        }
        .logout-button:hover {
            background: #bb2d3b;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Survey Summary</h1>
        
        <div class="completion-message">
            <h3>🎉 Congratulations!</h3>
            <p>You have successfully completed all sections of the faculty ranking survey.</p>
        </div>

        <div class="score-card">
            <div class="score-item">
                <span class="score-label">Program</span>
                <span class="score-value"><?php echo htmlspecialchars($program); ?></span>
            </div>
            <div class="score-item">
                <span class="score-label">Role</span>
                <span class="score-value"><?php echo htmlspecialchars($role); ?></span>
            </div>
            <div class="score-item">
                <span class="score-label">A. Professional Development</span>
                <span class="score-value"><?php echo $area1_total_score; ?> points</span>
            </div>
            <div class="score-item">
                <span class="score-label">B. Teaching Competence</span>
                <span class="score-value"><?php echo $area2_total; ?> points</span>
            </div>
            <div class="score-item">
                <span class="score-label">C. Community Service</span>
                <span class="score-value"><?php echo $area3_total; ?> points</span>
            </div>
            <div class="score-item total-score">
                <span class="score-label">Total Score</span>
                <span class="score-value"><?php echo $grand_total; ?> / 300</span>
            </div>
        </div>

        <div class="button-container">
            <button onclick="window.close();" class="button exit-button">Exit</button>
            <form method="post" style="flex: 1;">
                <button type="submit" name="logout" class="button logout-button">Logout</button>
            </form>
        </div>
    </div>
</body>
</html>