<?php
session_start();
include_once 'config/db.php';

// Check if this survey has already been submitted in the current session
$session_key = 'survey3_submitted_and_total_shown';
if (isset($_SESSION[$session_key]) && $_SESSION[$session_key] === true) {
    header("Location: summary.php"); // Redirect to summary.php if survey3 is already submitted
    exit();
}

// Define scoring parameters and max points for A. Professional Development
$scoring_structure = [
    'community_service' => [
        'label' => 'C. Community Service',
        'max_total' => 70,
        'items' => [
            'teaching_experience' => [
                'label' => '1. Teaching experience',
                'max_total' => 25,
                'sub_items' => [
                    'section_1_1' => [
                        'label' => '1.1 At the mother unit of DMSF',
                        'max_total' => 25,
                        'details' => [
                            '2 points per year for full time teaching load',
                            '1 point per year for part time teaching load'
                        ]
                    ],
                    'section_1_2' => [
                        'label' => '1.2 In other units of the DMSF or other schools',
                        'max_total' => 25,
                        'details' => [
                            '1 point per year for part time teaching load'
                        ]
                    ]
                ]
            ],
            'leadership_service' => [
                'label' => '2. Leadership and Service in the college / school',
                'max_total' => 30,
                'sub_items' => [
                    'section_2_1' => [
                        'label' => '2.1 Administrative service to mother unit',
                        'max_total' => 30,
                        'details' => [
                            '5 points per year as Dean (20 points maximum)',
                            'points per year as Asst. Dean / College Secretary (15 points maximum)',
                            'points per year as Department Chair (10 points maximum)',
                            '1 point per year as Section Head (8 points maximum)'
                        ]
                    ],
                    'section_2_2' => [
                        'label' => '2.2 Participation in Academic Committees',
                        'max_total' => 10,
                        'details' => [
                            '1 point per year as Committee Chairman (5 points maximum)',
                            '0.5 point per year as Committee Member (5 points maximum)'
                        ]
                    ],
                    'section_2_3' => [
                        'label' => '2.3 Participation in School Activities',
                        'max_total' => 20,
                        'sub_sections' => [
                            'section_2_3_1' => [
                                'label' => '2.3.1 Faculty Development',
                                'max_total' => 10,
                                'details' => [
                                    '0.2 point per seminar as participant (5 points maximum)',
                                    '0.5 point per seminar as organizer (4 points maximum)',
                                    '1 point per seminar as speaker (6 points maximum)'
                                ]
                            ],
                            'section_2_3_2' => [
                                'label' => '2.3.2 Faculty Meetings',
                                'max_total' => 5,
                                'details' => ['5 points maximum']
                            ],
                            'section_2_3_3' => [
                                'label' => '2.3.3 Other Official School Activities',
                                'max_total' => 5,
                                'details' => ['5 points maximum']
                            ]
                        ]
                    ]
                ]
            ],
            'student_advising' => [
                'label' => '3. Student Advising',
                'max_total' => 10,
                'sub_items' => [
                    'section_3_1' => [
                        'label' => '3.1 Independent Study',
                        'max_total' => 5,
                        'details' => ['1 point per student (5 points maximum)']
                    ],
                    'section_3_2' => [
                        'label' => '3.2 Academic Advising',
                        'max_total' => 5,
                        'details' => ['0.5 point per student (5 points maximum)']
                    ]
                ]
            ],
            'public_service_extension' => [
                'label' => '4. Public Service Extension',
                'max_total' => 5,
                'sub_items' => [
                    'section_4' => [
                        'label' => '4. Public Service Extension',
                        'max_total' => 5,
                        'details' => ['1 point per participation in health-related activities (5 points maximum)']
                    ]
                ]
            ]
        ]
    ]
];

// Update column mapping to match new structure
$column_mapping = [
    'teaching_experience_section_1_1' => 'teaching_experience_mother_unit',
    'teaching_experience_section_1_2' => 'teaching_experience_other_units_part_time',
    'leadership_service_section_2_1_dean' => 'leadership_service_dean',
    'leadership_service_section_2_1_asst_dean' => 'leadership_service_asst_dean',
    'leadership_service_section_2_1_department_chair' => 'leadership_service_department_chair',
    'leadership_service_section_2_1_section_head' => 'leadership_service_section_head',
    'leadership_service_section_2_2_chairman' => 'academic_committees_committee_chairman',
    'leadership_service_section_2_2_member' => 'academic_committees_committee_member',
    'leadership_service_section_2_3_1_participant' => 'school_activities_faculty_development_participant',
    'leadership_service_section_2_3_1_organizer' => 'school_activities_faculty_development_organizer',
    'leadership_service_section_2_3_1_speaker' => 'school_activities_faculty_development_speaker',
    'leadership_service_section_2_3_2' => 'school_activities_faculty_meetings',
    'leadership_service_section_2_3_3' => 'school_activities_other_official_school_activities',
    'student_advising_section_3_1' => 'student_advising_independent_study',
    'student_advising_section_3_2' => 'student_advising_academic_advising',
    'public_service_extension_section_4' => 'public_service_extension_health_related_activities'
];

$errors = [];
$scores = [];

// Define a mapping from scoring_structure keys to database column names
$column_mapping = [
    'teaching_experience_mother_unit_dmsf_full_time' => 'teaching_experience_mother_unit_full_time',
    'teaching_experience_mother_unit_dmsf_part_time' => 'teaching_experience_mother_unit_part_time',
    'teaching_experience_other_units_dmsf_part_time' => 'teaching_experience_other_units_part_time',
    'leadership_service_administrative_service_dean' => 'leadership_service_dean',
    'leadership_service_administrative_service_asst_dean' => 'leadership_service_asst_dean',
    'leadership_service_administrative_service_department_chair' => 'leadership_service_department_chair',
    'leadership_service_administrative_service_section_head' => 'leadership_service_section_head',
    'leadership_service_academic_committees_chairman' => 'academic_committees_committee_chairman',
    'leadership_service_academic_committees_member' => 'academic_committees_committee_member',
    'leadership_service_faculty_development_participant' => 'school_activities_faculty_development_participant',
    'leadership_service_faculty_development_organizer' => 'school_activities_faculty_development_organizer',
    'leadership_service_faculty_development_speaker' => 'school_activities_faculty_development_speaker',
    'leadership_service_faculty_meetings' => 'school_activities_faculty_meetings',
    'leadership_service_other_school_activities' => 'school_activities_other_official_school_activities',
    'student_advising_independent_study' => 'student_advising_independent_study',
    'student_advising_academic_advising' => 'student_advising_academic_advising',
    'public_service_extension_health_related_activities' => 'public_service_extension_health_related_activities',
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $total_community_service_score = 0;

    foreach ($scoring_structure['community_service']['items'] as $item_key => $item_data) {
        $item_total_score = 0;
        if (isset($item_data['sub_items'])) {
            foreach ($item_data['sub_items'] as $sub_item_key => $sub_item_data) {
                $input_name = $item_key . '_' . $sub_item_key;
                $db_column_name = $column_mapping[$input_name] ?? $input_name;
                $score = isset($_POST[$input_name]) ? (float)$_POST[$input_name] : 0.00;

                if ($score > $sub_item_data['max_total']) {
                    $errors[] = "Score for '{$sub_item_data['label']}' cannot exceed {$sub_item_data['max_total']} points.";
                }
                $scores[$db_column_name] = $score;
                $item_total_score += $score;
            }
        } else {
            $input_name = $item_key;
            $db_column_name = $column_mapping[$input_name] ?? $input_name;
            $score = isset($_POST[$input_name]) ? (float)$_POST[$input_name] : 0.00;
            $max_score = $item_data['max_total'] ?? $item_data['max'];
            if ($score > $max_score) {
                $errors[] = "Score for '{$item_data['label']}' cannot exceed {$max_score} points.";
            }
            $scores[$db_column_name] = $score;
            $item_total_score += $score;
        }
        if ($item_total_score > $item_data['max_total']) {
            $errors[] = "Total score for '{$item_data['label']}' cannot exceed {$item_data['max_total']} points. Current total: {$item_total_score}";
        }
        $total_community_service_score += $item_total_score;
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
        $sql = "INSERT INTO area3_responses ($columns, total, submitted_at) VALUES ($placeholders, ?, NOW())";
        
        $stmt = $conn->prepare($sql);
    
        if ($stmt) {
            $types = str_repeat('d', count($scores)) . 'd'; // 'd' for float scores, 'd' for total
            $bind_params = [];
            foreach ($scores as $score) {
                $bind_params[] = $score;
            }
            $bind_params[] = $total_community_service_score;
    
            $stmt->bind_param($types, ...$bind_params);
    
            if ($stmt->execute()) {
                $_SESSION['area3_total_score'] = $total_community_service_score; // Store total score in session
                $_SESSION[$session_key] = true;
                header("Location: summary.php"); // Redirect to summary.php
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
    echo '<input type="number" step="0.01" name="' . $name . '" min="0" max="' . $display_max . '" value="' . htmlspecialchars($current_value) . '" required>';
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
        .score-item.completed {
            background: #e8f5e9;
            border-left-color: #2e7d32;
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
                <?php if (!isset($_SESSION['survey2_submitted_and_total_shown']) || !$_SESSION['survey2_submitted_and_total_shown']): ?>
                    <form method="post" action="">
                        <h3><?php echo $scoring_structure['community_service']['label']; ?> (<?php echo $scoring_structure['community_service']['max_total']; ?> points maximum)</h3>
            <?php foreach ($scoring_structure['community_service']['items'] as $item_key => $item_data): ?>
                <div class="section">
                    <h3><?php echo $item_data['label']; ?></h3>
                    <?php if (isset($item_data['sub_items'])): ?>
                        <?php foreach ($item_data['sub_items'] as $sub_item_key => $sub_item_data): ?>
                                <?php render_score_input(
                                    $item_key . '_' . $sub_item_key,
                                    $sub_item_data['label'],
                                    $sub_item_data['max_total'] ?? null,
                                    $sub_item_data['max'] ?? null,
                                    $scores[$item_key . '_' . $sub_item_key] ?? '',
                                    $sub_item_data['details'] ?? []
                                ); ?>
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
                    const max = parseFloat(this.max);
                    const value = parseFloat(this.value);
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
    <div class="score-item completed">
        <h4>A. Professional Development</h4>
        <p><?php echo isset($_SESSION['area1_total_score']) ? $_SESSION['area1_total_score'] . ' points' : '0 points'; ?></p>
    </div>
    <div class="score-item completed">
        <h4>B. Teaching Competence</h4>
        <p><?php echo isset($_SESSION['area2_total_score']) ? $_SESSION['area2_total_score'] . ' points' : '0 points'; ?></p>
    </div>
    <div class="score-item current">
        <h4>C. Community Service</h4>
        <p>In Progress</p>
    </div>
    <div class="score-item">
        <h4>Total Score</h4>
        <p><?php 
            $total = (isset($_SESSION['area1_total_score']) ? $_SESSION['area1_total_score'] : 0) +
                    (isset($_SESSION['area2_total_score']) ? $_SESSION['area2_total_score'] : 0);
            echo $total . ' / 300';
        ?></p>
    </div>
</div>
</body>
</html>
