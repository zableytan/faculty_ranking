<?php
session_start();
include_once 'config/db.php';

// Check if this survey has already been submitted in the current session
$session_key = 'survey_submitted_area3';
if (isset($_SESSION[$session_key]) && $_SESSION[$session_key] === true) {
    header("Location: ../submission_success.php");
    exit();
}

// Define scoring parameters and max points for C. Community Service
$scoring_structure = [
    'community_service' => [
        'label' => 'C. Community Service',
        'max_total' => 100,
        'items' => [
            'teaching_experience' => [
                'label' => '1. Teaching experience',
                'max' => 25,
                'sub_items' => [
                    'at_mother_unit' => [
                        'label' => '1.1 At the mother unit of DMSF',
                        'max' => 25,
                        'details' => [
                            '2 points per year for full time teaching load',
                            '1 point per year for part time teaching load'
                        ]
                    ],
                    'in_other_units' => [
                        'label' => '1.2 In other units of the DMSF or other schools',
                        'max' => 25,
                        'details' => [
                            '1 point per year for part time teaching load'
                        ]
                    ]
                ]
            ],
            'leadership_and_service' => [
                'label' => '2. Leadership and Service in the college / school',
                'max' => 60,
                'sub_items' => [
                    'administrative_service' => [
                        'label' => '2.1 Administrative service to mother unit',
                        'max' => 30,
                        'details' => [
                            '5 points per year as Dean (20 points maximum)',
                            'points per year as Asst. Dean / College Secretary (15 points maximum)',
                            'points per year as Department Chair (10 points maximum)',
                            '1 point per year as Section Head (8 points maximum)'
                        ]
                    ],
                    'academic_committees' => [
                        'label' => '2.2 Participation in Academic Committees',
                        'max' => 10,
                        'details' => [
                            '1 point per year as Committee Chairman (5 points maximum)',
                            '0.5 point per year as Committee Member (5 points maximum)'
                        ]
                    ],
                    'school_activities' => [
                        'label' => '2.3 Participation in School Activities',
                        'max' => 20,
                        'sub_items' => [
                            'faculty_development' => [
                                'label' => '2.3.1 Faculty Development (10 points maximum)',
                                'max' => 10,
                                'details' => [
                                    '0.2 point per seminar as participant (5 points maximum)',
                                    '0.5 point per seminar as organizer (4 points maximum)',
                                    '1 point per seminar as speaker (6 points maximum)'
                                ]
                            ],
                            'faculty_meetings' => [
                                'label' => '2.3.2 Faculty Meetings (5 points maximum)',
                                'max' => 5
                            ],
                            'other_official_school_activities' => [
                                'label' => '2.3.3 Other Official School Activities (5 points maximum)',
                                'max' => 5
                            ]
                        ]
                    ]
                ]
            ],
            'student_advising' => [
                'label' => '3. Student Advising',
                'max' => 10,
                'sub_items' => [
                    'independent_study' => [
                        'label' => '3.1 Independent Study:',
                        'max' => 5,
                        'details' => [
                            '1 point per student (5 points maximum)'
                        ]
                    ],
                    'academic_advising' => [
                        'label' => '3.2 Academic Advising:',
                        'max' => 5,
                        'details' => [
                            '0.5 point per student (5 points maximum)'
                        ]
                    ]
                ]
            ],
            'public_service_extension' => [
                'label' => '4. Public Service Extension',
                'max' => 5,
                'details' => [
                    '1 point per participation in health-related activities (5 points maximum)'
                ]
            ]
        ]
    ]
];

$errors = [];
$scores = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    foreach ($scoring_structure['community_service']['items'] as $section_key => $section_data) {
        if (isset($section_data['sub_items'])) {
            foreach ($section_data['sub_items'] as $item_key => $item_data) {
                if (isset($item_data['sub_items'])) {
                    foreach ($item_data['sub_items'] as $sub_item_key => $sub_item_data) {
                        $full_name = $section_key . '_' . $item_key . '_' . $sub_item_key;
                        $score = isset($_POST[$full_name]) ? (int)$_POST[$full_name] : 0;
                        if ($score > $sub_item_data['max']) {
                            $errors[] = "Score for '{$sub_item_data['label']}' cannot exceed {$sub_item_data['max']} points.";
                        }
                        $scores[$full_name] = $score;
                    }
                } else {
                    $full_name = $section_key . '_' . $item_key;
                    $score = isset($_POST[$full_name]) ? (int)$_POST[$full_name] : 0;
                    if ($score > $item_data['max']) {
                        $errors[] = "Score for '{$item_data['label']}' cannot exceed {$item_data['max']} points.";
                    }
                    $scores[$full_name] = $score;
                }
            }
        } else {
            $score = isset($_POST[$section_key]) ? (int)$_POST[$section_key] : 0;
            if ($score > $section_data['max']) {
                $errors[] = "Score for '{$section_data['label']}' cannot exceed {$section_data['max']} points.";
            }
            $scores[$section_key] = $score;
        }
    }

    if (empty($errors)) {
        // Calculate total score
        $total_score = array_sum($scores);

        // Prepare for database insertion
        $columns = implode(', ', array_keys($scores));
        $placeholders = implode(', ', array_fill(0, count($scores), '?'));
        $sql = "INSERT INTO area3_responses ($columns, total, submitted_at) VALUES ($placeholders, ?, NOW())";
        
        $stmt = $conn->prepare($sql);

        if ($stmt) {
            $types = str_repeat('i', count($scores)) . 'i'; // 'i' for integer questions and one for total
            $bind_params = array_values($scores);
            $bind_params[] = $total_score;
            $stmt->bind_param($types, ...$bind_params);

            if ($stmt->execute()) {
                 $_SESSION['area3_total_score'] = $total_score; // Store total score in session
                 $_SESSION[$session_key] = true;
                header("Location: summary.php"); // Redirect to summary.php
                $_SESSION['survey3_submitted_and_total_shown'] = true; // Set flag to show total on same page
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

function render_score_input($name, $label, $max, $current_value = '', $details = []) {
    echo '<div class="question-card">';
    echo '<label>' . $label . ' (Max: ' . $max . ' points)</label>';
    echo '<input type="number" name="' . $name . '" min="0" max="' . $max . '" value="' . htmlspecialchars($current_value) . '" required>';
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
    <title>Faculty Evaluation Score Sheet - Community Service</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f6f8fa;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 700px;
            margin: 32px auto;
            background: #fff;
            padding: 24px 32px;
            border-radius: 14px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.07);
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
        <h2>Faculty Evaluation Score Sheet</h2>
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
                <form method="post" action="">
                <?php if (!isset($_SESSION['survey3_submitted_and_total_shown']) || !$_SESSION['survey3_submitted_and_total_shown']): ?>
                    <form method="post" action="">
             <?php foreach ($scoring_structure as $section_key => $section_data): ?>
                 <div class="section">
                     <h3><?php echo $section_data['label']; ?> (<?php echo $section_data['max_total']; ?> points maximum)</h3>
                    <?php foreach ($section_data['items'] as $item_key => $item_data): ?>
                        <?php if (isset($item_data['sub_items'])): ?>
                            <div class="standard-box">
                                <div class="standard-title"><?php echo $item_data['label']; ?></div>
                                <?php if (isset($item_data['description'])): ?>
                                    <div class="standard-desc"><?php echo $item_data['description']; ?></div>
                                <?php endif; ?>
                                <?php if (isset($item_data['details'])): ?>
                                    <ul>
                                        <?php foreach ($item_data['details'] as $detail): ?>
                                            <li><?php echo $detail; ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </div>
                            <?php foreach ($item_data['sub_items'] as $sub_item_key => $sub_item_data): ?>
                                <?php if (isset($sub_item_data['sub_items'])): ?>
                                    <div class="standard-box">
                                        <div class="standard-title"><?php echo $sub_item_data['label']; ?></div>
                                        <?php if (isset($sub_item_data['description'])): ?>
                                            <div class="standard-desc"><?php echo $sub_item_data['description']; ?></div>
                                        <?php endif; ?>
                                        <?php if (isset($sub_item_data['details'])): ?>
                                            <ul>
                                                <?php foreach ($sub_item_data['details'] as $detail): ?>
                                                    <li><?php echo $detail; ?></li>
                                                <?php endforeach; ?>
                                            </ul>
                                        <?php endif; ?>
                                    </div>
                                    <?php foreach ($sub_item_data['sub_items'] as $sub_sub_item_key => $sub_sub_item_data): ?>
                                        <?php render_score_input(
                                            $item_key . '_' . $sub_item_key . '_' . $sub_sub_item_key,
                                            $sub_sub_item_data['label'],
                                            $sub_sub_item_data['max'],
                                            $scores[$item_key . '_' . $sub_item_key . '_' . $sub_sub_item_key] ?? '',
                                            $sub_sub_item_data['details'] ?? []
                                        ); ?>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <?php render_score_input(
                                        $item_key . '_' . $sub_item_key,
                                        $sub_item_data['label'],
                                        $sub_item_data['max'],
                                        $scores[$item_key . '_' . $sub_item_key] ?? '',
                                        $sub_item_data['details'] ?? []
                                    ); ?>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="standard-box">
                                <div class="standard-title"><?php echo $item_data['label']; ?></div>
                                <?php if (isset($item_data['description'])): ?>
                                    <div class="standard-desc"><?php echo $item_data['description']; ?></div>
                                <?php endif; ?>
                                <?php if (isset($item_data['details'])): ?>
                                    <ul>
                                        <?php foreach ($item_data['details'] as $detail): ?>
                                            <li><?php echo $detail; ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </div>
                            <?php render_score_input(
                                $item_key,
                                $item_data['label'],
                                $item_data['max'],
                                $scores[$item_key] ?? '',
                                $item_data['details'] ?? []
                            ); ?>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
            <button type="submit">Next</button>
        </form>
        <?php elseif (isset($_SESSION['survey3_submitted_and_total_shown']) && $_SESSION['survey3_submitted_and_total_shown'] === true): ?>
            <div class="total-score-display">
                <h3>Area C: Community Service Total Score: <?php echo $_SESSION['area3_total_score']; ?></h3>
                <form action="summary.php" method="get">
                    <button type="submit">View Grand Total</button>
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
</html>
