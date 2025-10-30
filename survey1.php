<?php
session_start();
include_once 'config/db.php';

// Check if this survey has already been submitted in the current session
$session_key = 'survey_submitted_area1';
if (isset($_SESSION[$session_key]) && $_SESSION[$session_key] === true) {
    header("Location: survey2.php");
    exit();
}

// Define scoring parameters and max points for A. Professional Development
$scoring_structure = [
    'professional_development' => [
        'label' => 'A. Professional Development',
        'max_total' => 100,
        'items' => [
            'academic_achievement' => [
                'label' => '1. Academic Achievement',
                'sub_items' => [
                    'graduate_degrees' => [
                        'label' => '1.1 Graduate degrees within the field of teaching or specialty',
                        'sub_items' => [
                            'master_degree' => [
                                'label' => "Master's Degree / Board Certified Specialty, or",
                                'max_total' => 25,
                                'details' => [
                                    'Masteral graduate units earned within the last five years:',
                                    '1 point for every 2 units earned not exceeding 15 points',
                                    'points for passing the comprehensive exam',
                                    '5 points for thesis passed'
                                ]
                            ],
                            'phd_degree' => [
                                'label' => 'Ph.D. Degree / Board Certified Sub-Specialty, or',
                                'max_total' => 25,
                                'details' => [
                                    'Doctoral graduate units earned within the last five years:',
                                    '1 point for every 2 units earned not exceeding 15 pts.',
                                    'points for passing the comprehensive exam',
                                    '5 points for dissertation passed'
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            'advance_training' => [
                'label' => '1.2 Advance Training or postgraduate training in accredited programs in the field of teaching or specialty',
                'max_total' => 10,
                'details' => [
                    'Per attendance not exceeding 10 points:',
                    '1 point for every 12-hour to less than one month training',
                    'points for every 1-month to less than 3-month training',
                    'points for every 3-month to less than 6-month training',
                    '4 points for every 6-month or more training'
                ]
            ],
            'research_publication' => [
                'label' => '1.3 Research and Publication within the field of teaching or specialty',
                'max_total' => 25,
                'details' => [
                    '10 points for one or two original research unpublished',
                    '15 points for one or two original research published',
                    '25 points for three or more original research published'
                ]
            ],
            'affiliation' => [
                'label' => '1.4. Affiliation with professional organizations within the field of teaching or specialty:',
                'max_total' => 10,
                'details' => [
                    '1 point for each membership not exceeding 5 points',
                    '1 point for each official position not exceeding 5 points'
                ]
            ],
            'honors_special_recognitions' => [
                'label' => '1.5. Honors and Special Recognitions within the field of teaching or specialty',
                'max_total' => 5,
                'details' => [
                    '1 point per commendation not exceeding 5 points'
                ]
            ]
        ]
    ]
];

$errors = [];
$scores = [];

// Define a mapping from scoring_structure keys to database column names
$column_mapping = [
    'academic_achievement_graduate_degrees_master_degree' => 'master_degree',
    'academic_achievement_graduate_degrees_phd_degree' => 'phd_degree',
    'advance_training' => 'advance_training',
    'research_publication' => 'research_publication',
    'affiliation' => 'professional_affiliation',
    'honors_special_recognitions' => 'honors_recognitions',
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    foreach ($scoring_structure['professional_development']['items'] as $item_key => $item_data) {
        if (isset($item_data['sub_items'])) {
            foreach ($item_data['sub_items'] as $sub_item_key => $sub_item_data) {
                if (isset($sub_item_data['sub_items'])) {
                    foreach ($sub_item_data['sub_items'] as $sub_sub_item_key => $sub_sub_item_data) {
                        $input_name = $item_key . '_' . $sub_item_key . '_' . $sub_sub_item_key;
                        $db_column_name = $column_mapping[$input_name] ?? $sub_sub_item_key;
                        $score = isset($_POST[$input_name]) ? (int)$_POST[$input_name] : 0;
                        if ($score > $sub_sub_item_data['max_total']) {
                            $errors[] = "Score for '{$sub_sub_item_data['label']}' cannot exceed {$sub_sub_item_data['max_total']} points.";
                        }
                        $scores[$db_column_name] = $score;
                    }
                } else {
                    // This block is intentionally left empty. If a sub_item has sub_items but no sub_sub_items, and no 'max' itself,
                    // it's considered a container and not an input field for score collection.
                }
            }
        } elseif (isset($item_data['max_total']) || isset($item_data['max'])) {
            // This block handles items that are directly under 'items' and have an input field
            $input_name = $item_key;
            $db_column_name = $column_mapping[$input_name] ?? $item_key;
            $score = isset($_POST[$input_name]) ? (int)$_POST[$input_name] : 0;
            $max_score = $item_data['max_total'] ?? $item_data['max'];
            if ($score > $max_score) {
                $errors[] = "Score for '{$item_data['label']}' cannot exceed {$max_score} points.";
            }
            $scores[$db_column_name] = $score;
        }
    }

    // Handle masteral_units and doctoral_units separately if they are not direct inputs but need to be stored
    // For now, assuming they are not collected via direct input fields based on the scoring_structure provided.
    // If they are meant to be collected, the scoring_structure and render_score_input would need to be updated.
    // $scores['masteral_units'] = 0; // Default to 0 or retrieve from another source if applicable
    // $scores['doctoral_units'] = 0; // Default to 0 or retrieve from another source if applicable

    if (empty($errors)) {
        // Calculate total score
        $total_score = array_sum($scores);

        // Prepare for database insertion
        $columns = implode(', ', array_keys($scores));
        $placeholders = implode(', ', array_fill(0, count($scores), '?'));
        $sql = "INSERT INTO area1_responses ($columns, total, submitted_at) VALUES ($placeholders, ?, NOW())";
        
        $stmt = $conn->prepare($sql);
    
        if ($stmt) {
            $types = str_repeat('d', count($scores)) . 'd'; // 'd' for float scores, 'd' for total
            $bind_params = [];
            foreach ($scores as $score) {
                $bind_params[] = $score;
            }
            $bind_params[] = $total_score;
    
            $stmt->bind_param($types, ...$bind_params);
    
            if ($stmt->execute()) {
                $_SESSION['area1_total_score'] = $total_score; // Store total score in session
                $_SESSION[$session_key] = true;
                header("Location: survey2.php"); // Redirect to survey2.php
                exit();
            } else {
                $errors[] = "Database error: " . $stmt->error;
            }
            $stmt->close();
        } else {
                $errors[] = "Error preparing statement: " . $conn->error;
        }
        $conn->close();
    }
}

function render_score_input($name, $label, $max_total = null, $max = null, $current_value = '', $details = []) {
    $display_max = $max_total ?? $max;
    echo '<div class="question-card">';
    echo '<label>' . $label . ' (Max: ' . $display_max . ' points)</label>';
    echo '<input type="number" name="' . $name . '" min="0" max="' . $display_max . '" value="' . htmlspecialchars($current_value) . '" required>';
    echo '<div id="error-' . $name . '" class="error-message-inline"></div>';
    if (!empty($details)) {
        echo '<ul>';
        foreach ($details as $detail) {
            echo '<li>' . $detail . '</li>';
        }
        echo '</ul>';
    }
    echo '</div>';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Institutional Faculty Ranking</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f6f8fa;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center; /* Center content horizontally */
            align-items: flex-start; /* Align items to the top */
            min-height: 100vh; /* Ensure body takes full viewport height */
        }
        .container {
            flex: 1;
            max-width: 700px;
            margin: 32px 16px; /* Adjust margin for centering and spacing */
            background: #fff;
            padding: 24px 32px;
            border-radius: 14px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.07);
        }
        .score-sidebar {
            width: 250px;
            background: #fff;
            padding: 20px;
            margin: 32px 16px 32px 0; /* Adjust margin for centering and spacing */
            border-radius: 14px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.07);
            height: fit-content;
            position: sticky;
            top: 32px;
        }
        .score-item {
            background: #f0f4fa;
            border-left: 4px solid #186098;
            padding: 12px;
            margin-bottom: 12px;
            border-radius: 6px;
        }
        .score-item.current {
            background: #e3efff;
            border-left-color: #0056b3;
        }
        .score-item h4 {
            margin: 0 0 5px 0;
            color: #2d3a4a;
        }
        .score-item p {
            margin: 0;
            color: #3b4a5a;
            font-weight: bold;
        }
        h2 {
            text-align: center;
            margin-bottom: 18px;
            font-weight: 600;
            color: #2d3a4a;
        }
        img[alt="QR Code for Faculty Ranking"] {
            display: block;
            margin: 20px auto;
            max-width: 150px; /* Set a max-width for the QR code */
            height: auto;
        }
        h3 {
            text-align: left;
            margin: 32px 0 18px 0;
            font-size: 1.15rem;
            color: #3b4a5a;
            font-weight: 500;
        }
        .rating-guide {
            background: #f0f4fa;
            border-left: 4px solid #186098;
            padding: 12px 18px;
            margin-bottom: 28px;
            font-size: 15px;
            color: #3b4a5a;
        }
        .error-messages {
            background: #ffe0e0;
            border-left: 4px solid #cc0000;
            padding: 12px 18px;
            margin-bottom: 28px;
            color: #cc0000;
        }
        form {
            margin: 0;
        }
        .section {
            margin-bottom: 18px;
        }
        .sub-item-heading {
            font-weight: 600;
            color: #3b4a5a;
            font-size: 1.05rem;
            margin-top: 15px;
            margin-bottom: 10px;
        }
        .question-card {
            background: #f8fafc;
            border-radius: 10px;
            box-shadow: 0 1px 4px rgba(80,120,200,0.04);
            padding: 18px 16px 12px 16px;
            margin-bottom: 18px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .question-card label {
            font-weight: 400;
            color: #2d3a4a;
            font-size: 1rem;
            margin-bottom: 0;
        }
        .question-card input[type="number"] {
            padding: 8px 12px;
            border: 1px solid #c3d2f7;
            border-radius: 6px;
            font-size: 1rem;
            width: 100px; /* Adjust width as needed */
        }
        button {
            background: linear-gradient(90deg, #186098 60%, #124C7A 100%);
            color: #fff;
            border: none;
            padding: 14px 0;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            margin: 32px 0 0 0;
            box-shadow: 0 2px 8px rgba(80,120,200,0.08);
            transition: background 0.2s;
        }
        button:hover {
            background: linear-gradient(90deg, #124C7A 60%, #186098 100%);
        }
        @media (max-width: 1024px) {
            .container {
                max-width: 90%;
                margin: 20px auto;
                padding: 20px;
            }
        }

        @media (max-width: 768px) {
            .container {
                max-width: 95%;
                margin: 15px auto;
                padding: 15px;
            }
            h2 {
                font-size: 1.8rem;
            }
            h3 {
                font-size: 1.1rem;
            }
            .rating-guide, .standard-desc, .question-card label {
                font-size: 0.95rem;
            }
        }

        @media (max-width: 480px) {
            .container {
                max-width: 100%;
                margin: 0;
                padding: 10px;
                border-radius: 0;
                box-shadow: none;
            }
            h2 {
                font-size: 1.5rem;
                margin-bottom: 15px;
            }
            h3 {
                font-size: 1rem;
                margin: 25px 0 15px 0;
            }
            .rating-guide, .standard-desc, .question-card label {
                font-size: 0.9rem;
            }
            .question-card {
                padding: 15px;
            }
            button {
                padding: 12px 0;
                font-size: 1rem;
                margin-top: 25px;
            }
        }
        .standard-box {
            background: #eaf3ff;
            border-left: 4px solid #186098;
            padding: 14px 18px 10px 18px;
            margin-bottom: 18px;
            border-radius: 8px;
            box-shadow: 0 1px 4px rgba(80,120,200,0.04);
        }
        .standard-title {
            font-weight: 600;
            color: #186098;
            font-size: 1.05rem;
            margin-bottom: 4px;
        }
        .standard-desc {
            color: #3b4a5a;
            font-size: 0.98rem;
        }
        .error-message-inline {
            color: red;
            font-size: 0.85rem;
            margin-top: 5px;
        }
        ul {
            list-style-type: disc;
            margin-left: 20px;
            padding: 0;
        }
        ul li {
            margin-bottom: 5px;
            color: #3b4a5a;
            font-size: 0.98rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Institutional Faculty Ranking</h2>
        <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=https://drive.google.com/file/d/1igq8PmlIpvexe-scUFF38Y1-8f41Xkew/view?usp=sharing" alt="QR Code for Faculty Ranking"/>
        <div class="rating-guide">
            <strong>Scoring Instructions:</strong><br>
            Enter scores for each parameter. Values cannot exceed the maximum points indicated.
        </div>
        <?php if (!empty($errors)): ?>
            <div class="error-messages">
                <?php foreach ($errors as $error): ?>
                    <p><?php echo $error; ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
                <?php if (!isset($_SESSION['survey_submitted_area1']) || !$_SESSION['survey_submitted_area1']): ?>
                    <form method="post" action="">
                        <h3><?php echo $scoring_structure['professional_development']['label']; ?> (<?php echo $scoring_structure['professional_development']['max_total']; ?> points maximum)</h3>
            <?php foreach ($scoring_structure['professional_development']['items'] as $item_key => $item_data): ?>
                <div class="section">
                    <h3><?php echo $item_data['label']; ?></h3>
                    <?php if (isset($item_data['sub_items'])): ?>
                        <?php foreach ($item_data['sub_items'] as $sub_item_key => $sub_item_data): ?>
                            <?php if ($sub_item_key === 'graduate_degrees'): ?>
                                <h4 class="sub-item-heading"><?php echo $sub_item_data['label']; ?></h4>
                            <?php endif; ?>
                            <?php if (isset($sub_item_data['sub_items'])): ?>
                                <?php foreach ($sub_item_data['sub_items'] as $sub_sub_item_key => $sub_sub_item_data): ?>
                                    <?php render_score_input(
                                    $item_key . '_' . $sub_item_key . '_' . $sub_sub_item_key,
                                    $sub_sub_item_data['label'],
                                    $sub_sub_item_data['max_total'] ?? null,
                                    $sub_sub_item_data['max'] ?? null,
                                    $scores[$item_key . '_' . $sub_item_key . '_' . $sub_sub_item_key] ?? '',
                                    $sub_sub_item_data['details'] ?? []
                                ); ?>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <?php render_score_input(
                                    $item_key . '_' . $sub_item_key,
                                    $sub_item_data['label'],
                                    $sub_item_data['max_total'] ?? null,
                                    $sub_item_data['max'] ?? null,
                                    $scores[$item_key . '_' . $sub_item_key] ?? '',
                                    $sub_item_data['details'] ?? []
                                ); ?>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <?php render_score_input(
                            $item_key,
                            $item_data['label'],
                            $item_data['max_total'] ?? null,
                            $item_data['max'] ?? null,
                            $scores[$item_key] ?? '',
                            $item_data['details'] ?? []
                        ); ?>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
            <button type="submit">Next</button>
        </form>
        <?php elseif (isset($_SESSION['survey2_submitted_and_total_shown']) && $_SESSION['survey2_submitted_and_total_shown'] === true): ?>
            <div class="total-score-display">
                <h3>Area B: Teaching Competence Total Score: <?php echo $_SESSION['area2_total_score']; ?></h3>
                <form action="survey3.php" method="get">
                    <button type="submit">Next</button>
                </form>
            </div>
         <?php endif; ?>
     </div>
     <script>
        document.addEventListener('DOMContentLoaded', function() {
            const numberInputs = document.querySelectorAll('input[type="number"]');

            numberInputs.forEach(input => {
                input.addEventListener('input', function() {
                    const max = parseInt(this.max);
                    const value = parseInt(this.value);
                    const name = this.name;
                    let errorMessage = document.getElementById(`error-${name}`);

                    if (value > max) {
                        if (!errorMessage) {
                            errorMessage = document.createElement('div');
                            errorMessage.id = `error-${name}`;
                            errorMessage.className = 'error-message-inline';
                            this.parentNode.appendChild(errorMessage);
                        }
                        errorMessage.textContent = `Score cannot exceed ${max} points.`;
                        this.setCustomValidity(`Score cannot exceed ${max} points.`);
                    } else {
                        if (errorMessage) {
                            errorMessage.textContent = '';
                        }
                        this.setCustomValidity('');
                    }
                });
            });
        });
    </script>
</body>
<div class="score-sidebar">
    <h3>Score Progress</h3>
    <div class="score-item current">
        <h4>A. Professional Development</h4>
        <p>In Progress</p>
    </div>
    <div class="score-item">
        <h4>B. Teaching Competence</h4>
        <p>Not Started</p>
    </div>
    <div class="score-item">
        <h4>C. Community Service</h4>
        <p>Not Started</p>
    </div>
    <div class="score-item">
        <h4>Total Score</h4>
        <p>0 / 300</p>
    </div>
</div>
</html>