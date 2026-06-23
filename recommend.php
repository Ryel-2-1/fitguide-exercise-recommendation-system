<?php
require_once 'config/db.php';

function cleanInput($value) {
    return htmlspecialchars(trim((string) $value), ENT_QUOTES, 'UTF-8');
}

function labelText($value) {
    $labels = [
        'lose_weight' => 'Lose Weight',
        'build_muscle' => 'Build Muscle',
        'improve_stamina' => 'Improve Stamina',
        'improve_flexibility' => 'Improve Flexibility',
        'beginner' => 'Beginner',
        'average' => 'Average',
        'athletic' => 'Athletic',
        'overweight' => 'Overweight',
        'low_stamina' => 'Low Stamina',
        'light' => 'Light',
        'moderate' => 'Moderate',
        'intense' => 'Intense',
        'morning' => 'Morning',
        'afternoon' => 'Afternoon',
        'evening' => 'Evening',
        'flexible' => 'Flexible / Any Time'
    ];

    return $labels[$value] ?? $value;
}

function workoutDays($daysPerWeek) {
    $patterns = [
        2 => ['Monday', 'Thursday'],
        3 => ['Monday', 'Wednesday', 'Friday'],
        4 => ['Monday', 'Tuesday', 'Thursday', 'Saturday'],
        5 => ['Monday', 'Tuesday', 'Wednesday', 'Friday', 'Saturday']
    ];

    return $patterns[$daysPerWeek] ?? ['Monday', 'Wednesday', 'Friday'];
}

function buildWeeklySchedule($daysPerWeek, $minutes, $preferredTime, $exerciseName, $intensity) {
    $selectedDays = workoutDays($daysPerWeek);
    $allDays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
    $timeText = $preferredTime === 'flexible' ? 'Any available time' : labelText($preferredTime);
    $schedule = [];

    foreach ($allDays as $day) {
        if (in_array($day, $selectedDays)) {
            $schedule[] = [
                'day' => $day,
                'type' => 'workout',
                'label' => $exerciseName,
                'description' => $timeText . ' • ' . $minutes . ' minutes • ' . labelText($intensity) . ' intensity'
            ];
        } else {
            $schedule[] = [
                'day' => $day,
                'type' => 'rest',
                'label' => 'Recovery',
                'description' => 'Rest, recovery, or light stretching'
            ];
        }
    }

    return $schedule;
}

function intensityLevel($intensity) {
    $levels = [
        'light' => 1,
        'moderate' => 2,
        'intense' => 3
    ];

    return $levels[$intensity] ?? 1;
}

function isSafeIntensity($userIntensity, $exerciseIntensity) {
    return intensityLevel($exerciseIntensity) <= intensityLevel($userIntensity);
}

function difficultyPercent($difficulty) {
    $difficulty = strtolower($difficulty);

    if (str_contains($difficulty, 'advanced')) {
        return 90;
    }

    if (str_contains($difficulty, 'moderate')) {
        return 65;
    }

    return 35;
}

function intensityPercent($intensity) {
    $percentages = [
        'light' => 35,
        'moderate' => 65,
        'intense' => 90
    ];

    return $percentages[$intensity] ?? 50;
}

function timePercent($minutes) {
    return min(100, max(10, round(($minutes / 60) * 100)));
}

function getFitnessMatch($exercise, $goal, $fitnessLevel, $intensity, $scheduleMinutes, $daysPerWeek) {
    $goalMatch = ($exercise['goal'] ?? '') === $goal;
    $fitnessMatch = ($exercise['fitness_level'] ?? '') === $fitnessLevel;
    $intensitySafe = isSafeIntensity($intensity, $exercise['intensity'] ?? 'light');
    $timeFits = (int) ($exercise['schedule_minutes'] ?? 0) <= $scheduleMinutes;

    $minDays = (int) ($exercise['min_days_per_week'] ?? 3);
    $maxDays = (int) ($exercise['max_days_per_week'] ?? 5);
    $frequencyFits = $daysPerWeek >= $minDays && $daysPerWeek <= $maxDays;

    if ($goalMatch && $fitnessMatch && $intensitySafe && $timeFits && $frequencyFits) {
        return 'Best Match';
    }

    if ($goalMatch && $intensitySafe && $timeFits) {
        return 'Good Match';
    }

    if ($goalMatch && $intensitySafe) {
        return 'Modified Fit';
    }

    return 'General Alternative';
}

function getMatchPriority($matchLabel) {
    $priorities = [
        'Best Match' => 1,
        'Good Match' => 2,
        'Modified Fit' => 3,
        'General Alternative' => 4
    ];

    return $priorities[$matchLabel] ?? 5;
}

function getRecommendationBasis($exercise, $goal, $fitnessLevel, $intensity, $scheduleMinutes, $daysPerWeek, $matchLabel) {
    $basis = [];

    if (($exercise['goal'] ?? '') === $goal) {
        $basis[] = 'Type: This exercise supports your fitness goal to ' . strtolower(labelText($goal)) . '.';
    }

    if (($exercise['fitness_level'] ?? '') === $fitnessLevel) {
        $basis[] = 'Condition: This exercise is suitable for your fitness level or condition: ' . labelText($fitnessLevel) . '.';
    } else {
        $basis[] = 'Condition: This is the closest safe exercise available based on your selected fitness level.';
    }

    if (isSafeIntensity($intensity, $exercise['intensity'] ?? 'light')) {
        $basis[] = 'Intensity: The exercise intensity is within your preferred level.';
    } else {
        $basis[] = 'Intensity: The exercise should be adjusted to match your preferred intensity.';
    }

    if ((int) ($exercise['schedule_minutes'] ?? 0) <= $scheduleMinutes) {
        $basis[] = 'Time: The exercise can fit within your available ' . $scheduleMinutes . ' minutes per session.';
    } else {
        $basis[] = 'Time: The exercise may need to be shortened to fit your available schedule.';
    }

    $minDays = (int) ($exercise['min_days_per_week'] ?? 3);
    $maxDays = (int) ($exercise['max_days_per_week'] ?? 5);

    if ($daysPerWeek >= $minDays && $daysPerWeek <= $maxDays) {
        $basis[] = 'Frequency: Your selected ' . $daysPerWeek . ' days per week fits the recommended frequency for this exercise.';
    } else {
        $basis[] = 'Frequency: Your weekly schedule can still be used, but rest days should be managed properly.';
    }

    $basis[] = 'Fitness Match: The system classified this recommendation as "' . $matchLabel . '" using the FITT principle.';

    return $basis;
}

function buildExerciseSteps($exerciseName, $exercisePlan, $minutes) {
    $warmup = min(5, max(3, (int) round($minutes * 0.15)));
    $cooldown = min(5, max(3, (int) round($minutes * 0.15)));
    $main = max(5, $minutes - $warmup - $cooldown);

    return [
        [
            'title' => 'Warm-up (' . $warmup . ' mins)',
            'description' => 'Start with gentle movements, light marching, arm circles, or dynamic stretching.'
        ],
        [
            'title' => 'Main Workout (' . $main . ' mins)',
            'description' => $exercisePlan
        ],
        [
            'title' => 'Cool-down (' . $cooldown . ' mins)',
            'description' => 'End with slow breathing and light stretching to help your body recover.'
        ]
    ];
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$goal = $_POST['goal'] ?? '';
$fitnessLevel = $_POST['fitness_level'] ?? '';
$intensity = $_POST['intensity'] ?? '';
$scheduleMinutes = isset($_POST['schedule_minutes']) ? (int) $_POST['schedule_minutes'] : 0;
$daysPerWeek = isset($_POST['days_per_week']) ? (int) $_POST['days_per_week'] : 0;
$preferredTime = $_POST['preferred_time'] ?? '';

$allowedGoals = ['lose_weight', 'build_muscle', 'improve_stamina', 'improve_flexibility'];
$allowedFitnessLevels = ['beginner', 'average', 'athletic', 'overweight', 'low_stamina'];
$allowedIntensities = ['light', 'moderate', 'intense'];
$allowedSchedules = [15, 20, 30, 45, 60];
$allowedDays = [2, 3, 4, 5];
$allowedTimes = ['morning', 'afternoon', 'evening', 'flexible'];

if (
    !in_array($goal, $allowedGoals) ||
    !in_array($fitnessLevel, $allowedFitnessLevels) ||
    !in_array($intensity, $allowedIntensities) ||
    !in_array($scheduleMinutes, $allowedSchedules) ||
    !in_array($daysPerWeek, $allowedDays) ||
    !in_array($preferredTime, $allowedTimes)
) {
    die('Invalid input. Please go back and try again.');
}

$stmt = $pdo->query('SELECT * FROM exercises');
$exercises = $stmt->fetchAll(PDO::FETCH_ASSOC);

$rankedExercises = [];

foreach ($exercises as $exercise) {
    $matchLabel = getFitnessMatch($exercise, $goal, $fitnessLevel, $intensity, $scheduleMinutes, $daysPerWeek);
    $goalMatchSort = (($exercise['goal'] ?? '') === $goal) ? 0 : 1;
    $matchPriority = getMatchPriority($matchLabel);
    $fitnessDifference = (($exercise['fitness_level'] ?? '') === $fitnessLevel) ? 0 : 1;
    $intensityDifference = abs(intensityLevel($intensity) - intensityLevel($exercise['intensity'] ?? 'light'));
    $timeDifference = abs($scheduleMinutes - (int) ($exercise['schedule_minutes'] ?? 0));

    $rankedExercises[] = [
        'exercise' => $exercise,
        'match_label' => $matchLabel,
        'basis' => getRecommendationBasis($exercise, $goal, $fitnessLevel, $intensity, $scheduleMinutes, $daysPerWeek, $matchLabel),
        'goal_match_sort' => $goalMatchSort,
        'match_priority' => $matchPriority,
        'fitness_difference' => $fitnessDifference,
        'intensity_difference' => $intensityDifference,
        'time_difference' => $timeDifference
    ];
}

usort($rankedExercises, function ($a, $b) {
    if ($a['goal_match_sort'] !== $b['goal_match_sort']) {
        return $a['goal_match_sort'] <=> $b['goal_match_sort'];
    }

    if ($a['match_priority'] !== $b['match_priority']) {
        return $a['match_priority'] <=> $b['match_priority'];
    }

    if ($a['fitness_difference'] !== $b['fitness_difference']) {
        return $a['fitness_difference'] <=> $b['fitness_difference'];
    }

    if ($a['intensity_difference'] !== $b['intensity_difference']) {
        return $a['intensity_difference'] <=> $b['intensity_difference'];
    }

    return $a['time_difference'] <=> $b['time_difference'];
});

$best = $rankedExercises[0] ?? null;
$otherSuggestions = array_slice($rankedExercises, 1, 2);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recommendation Result - FitGuide</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header class="top-nav">
        <div class="nav-inner">
            <a class="brand" href="index.php">FitGuide</a>
            <nav class="nav-links">
                <a href="index.php">Home</a>
                <a href="#weekly-schedule">Schedule</a>
                <a href="#basis">Basis</a>
            </nav>
            <a class="nav-button" href="index.php">Try Again</a>
        </div>
    </header>

    <main class="page-wrapper">
        <section class="result-heading">
            <p class="pill">Recommendation Result</p>
            <h1>Your Performance Blueprint</h1>
            <p class="subtitle">Based on your selected fitness goal, condition, intensity, and available schedule.</p>
        </section>

        <section class="summary-grid">
            <div class="summary-item"><span class="summary-icon">🎯</span><div><small>Goal</small><strong><?= cleanInput(labelText($goal)); ?></strong></div></div>
            <div class="summary-item"><span class="summary-icon green">📊</span><div><small>Level</small><strong><?= cleanInput(labelText($fitnessLevel)); ?></strong></div></div>
            <div class="summary-item"><span class="summary-icon">⚡</span><div><small>Intensity</small><strong><?= cleanInput(labelText($intensity)); ?></strong></div></div>
            <div class="summary-item"><span class="summary-icon green">📅</span><div><small>Commitment</small><strong><?= cleanInput($daysPerWeek); ?> Days/Week</strong></div></div>
        </section>

        <?php if ($best): ?>
            <?php
                $exercise = $best['exercise'];
                $weeklySchedule = buildWeeklySchedule($daysPerWeek, $scheduleMinutes, $preferredTime, $exercise['exercise_name'], $intensity);
                $exerciseSteps = buildExerciseSteps($exercise['exercise_name'], $exercise['exercise_plan'], $scheduleMinutes);
                $difficultyWidth = difficultyPercent($exercise['difficulty']);
                $timeWidth = timePercent($scheduleMinutes);
                $intensityWidth = intensityPercent($exercise['intensity']);
            ?>

            <section class="result-layout">
                <div class="main-result-card">
                    <div class="match-badge">✓ <?= cleanInput($best['match_label']); ?></div>
                    <h2><?= cleanInput($exercise['exercise_name']); ?></h2>

                    <div class="metric-grid">
                        <div class="metric-box">
                            <small>Difficulty</small>
                            <strong><?= cleanInput($exercise['difficulty']); ?></strong>
                            <div class="progress-track"><span style="width: <?= cleanInput($difficultyWidth); ?>%"></span></div>
                        </div>

                        <div class="metric-box">
                            <small>Session Time</small>
                            <strong><?= cleanInput($scheduleMinutes); ?> Minutes</strong>
                            <div class="progress-track green"><span style="width: <?= cleanInput($timeWidth); ?>%"></span></div>
                        </div>

                        <div class="metric-box">
                            <small>Exercise Intensity</small>
                            <strong><?= cleanInput(labelText($exercise['intensity'])); ?></strong>
                            <div class="progress-track gradient"><span style="width: <?= cleanInput($intensityWidth); ?>%"></span></div>
                        </div>
                    </div>

                    <div class="why-card" id="basis">
                        <h3>ⓘ Why This Was Recommended</h3>
                        <p><?= cleanInput($best['basis'][0] ?? 'This exercise was selected based on your FITT profile.'); ?></p>
                    </div>

                    <div class="section-block">
                        <h3>Detailed Exercise Plan</h3>
                        <div class="step-list">
                            <?php foreach ($exerciseSteps as $step): ?>
                                <div class="step-item">
                                    <span>▶</span>
                                    <div>
                                        <strong><?= cleanInput($step['title']); ?></strong>
                                        <p><?= nl2br(cleanInput($step['description'])); ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="section-block basis-block">
                        <h3>Complete Recommendation Basis</h3>
                        <ul>
                            <?php foreach ($best['basis'] as $reason): ?>
                                <li><?= cleanInput($reason); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div class="safety-box">
                        <span>⚠️</span>
                        <p><strong>Safety Reminder:</strong> <?= nl2br(cleanInput($exercise['safety_reminder'])); ?></p>
                    </div>
                </div>

                <aside class="result-sidebar">
                    <div class="side-card" id="weekly-schedule">
                        <h3>Weekly Schedule</h3>
                        <div class="week-list">
                            <?php foreach ($weeklySchedule as $scheduleItem): ?>
                                <div class="week-item <?= $scheduleItem['type'] === 'workout' ? 'active-day' : ''; ?>">
                                    <div>
                                        <strong><?= cleanInput($scheduleItem['day']); ?></strong>
                                        <small><?= cleanInput($scheduleItem['description']); ?></small>
                                    </div>
                                    <span><?= cleanInput($scheduleItem['label']); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <?php if (!empty($otherSuggestions)): ?>
                        <div class="side-card">
                            <h3>Alternatives</h3>
                            <div class="alternative-list">
                                <?php foreach ($otherSuggestions as $item): ?>
                                    <div class="alternative-card">
                                        <div class="alternative-bg"></div>
                                        <div>
                                            <strong><?= cleanInput($item['exercise']['exercise_name']); ?></strong>
                                            <small><?= cleanInput($item['match_label']); ?></small>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="side-actions">
                        <button type="button" onclick="window.print()">🖨️ Save / Print Plan</button>
                        <button type="button" class="outline" onclick="navigator.clipboard && navigator.clipboard.writeText('My FitGuide plan: <?= cleanInput($exercise['exercise_name']); ?>'); alert('Plan title copied!');">🔗 Copy Plan Title</button>
                    </div>
                </aside>
            </section>

        <?php else: ?>
            <section class="main-result-card">
                <h2>No exercise data found.</h2>
                <p>Please import the database file first.</p>
            </section>
        <?php endif; ?>
    </main>

    <footer class="footer">
        <div class="footer-inner">
            <strong>FitGuide</strong>
            <span>Exercise recommendation system using the FITT principle.</span>
        </div>
    </footer>
</body>
</html>
