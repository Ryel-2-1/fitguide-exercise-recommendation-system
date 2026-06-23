CREATE DATABASE IF NOT EXISTS exercise_recommendation_db;
USE exercise_recommendation_db;

DROP TABLE IF EXISTS exercises;

CREATE TABLE exercises (
    id INT AUTO_INCREMENT PRIMARY KEY,
    exercise_name VARCHAR(100) NOT NULL,
    goal VARCHAR(50) NOT NULL,
    fitness_level VARCHAR(50) NOT NULL,
    intensity VARCHAR(50) NOT NULL,
    schedule_minutes INT NOT NULL,
    min_days_per_week INT NOT NULL,
    max_days_per_week INT NOT NULL,
    difficulty VARCHAR(50) NOT NULL,
    exercise_plan TEXT NOT NULL,
    safety_reminder TEXT NOT NULL
);

INSERT INTO exercises
(exercise_name, goal, fitness_level, intensity, schedule_minutes, min_days_per_week, max_days_per_week, difficulty, exercise_plan, safety_reminder)
VALUES
('Walking and Light Cardio', 'lose_weight', 'beginner', 'light', 20, 3, 5, 'Beginner Friendly',
'Walk at a comfortable pace. You may add light marching in place or simple step exercises. This is good for beginners because it is easy to follow and low risk.',
'Start slowly and stop if you feel pain, dizziness, or discomfort.'),

('Low-Impact Cardio', 'lose_weight', 'overweight', 'light', 30, 3, 5, 'Beginner Friendly',
'Do walking, cycling, or step exercises. Focus on steady movement without jumping to reduce stress on the joints.',
'Avoid high-impact jumping exercises and start with low-impact movements.'),

('Dance Fitness', 'lose_weight', 'average', 'moderate', 30, 3, 5, 'Moderate',
'Do simple dance fitness movements to burn calories while keeping the workout enjoyable and consistent.',
'Take short breaks when needed and drink water before and after the workout.'),

('HIIT Workout', 'lose_weight', 'athletic', 'intense', 20, 2, 3, 'Advanced',
'Do short high-intensity intervals such as jumping jacks, mountain climbers, squats, and rest intervals.',
'Only do intense workouts if your body is ready. Stop if you feel chest pain or dizziness.'),

('Basic Strength Training', 'build_muscle', 'beginner', 'moderate', 30, 2, 4, 'Beginner Friendly',
'Do squats, wall push-ups, lunges, and light dumbbell exercises. Focus on proper form instead of heavy weight.',
'Use proper form and avoid lifting heavy weights immediately.'),

('Bodyweight Strength Workout', 'build_muscle', 'average', 'moderate', 30, 3, 4, 'Moderate',
'Do push-ups, squats, planks, lunges, and glute bridges using your body weight.',
'Warm up before exercising and avoid pushing through joint pain.'),

('Dumbbell Full-Body Workout', 'build_muscle', 'athletic', 'intense', 45, 3, 5, 'Advanced',
'Do dumbbell squats, shoulder press, rows, lunges, push-ups, and core exercises.',
'Use weights that you can control safely. Do not sacrifice form for heavier weight.'),

('Brisk Walking and Jogging', 'improve_stamina', 'low_stamina', 'moderate', 20, 3, 5, 'Moderate',
'Start with brisk walking, then slowly add short jogging intervals as your stamina improves.',
'Increase intensity gradually and rest when needed.'),

('Chair Exercises', 'improve_stamina', 'overweight', 'light', 15, 3, 5, 'Beginner Friendly',
'Do seated marching, arm raises, seated leg lifts, and gentle standing movements.',
'Use a stable chair and avoid movements that cause pain or discomfort.'),

('Endurance Cardio Circuit', 'improve_stamina', 'average', 'moderate', 30, 3, 5, 'Moderate',
'Do a circuit of brisk walking, step-ups, jumping jacks, and light jogging.',
'Rest between exercises and keep a pace that you can maintain.'),

('Running Intervals', 'improve_stamina', 'athletic', 'intense', 30, 2, 4, 'Advanced',
'Alternate between fast running and slow jogging or walking recovery intervals.',
'Warm up first and avoid overtraining to reduce injury risk.'),

('Yoga and Stretching', 'improve_flexibility', 'beginner', 'light', 15, 3, 5, 'Beginner Friendly',
'Do basic stretches, breathing exercises, and beginner yoga poses.',
'Do not force stretches beyond your comfortable range.'),

('Mobility Flow', 'improve_flexibility', 'average', 'moderate', 20, 3, 5, 'Moderate',
'Do hip circles, shoulder mobility, hamstring stretches, lunging stretches, and spine rotations.',
'Move slowly and avoid bouncing during stretches.'),

('Athletic Mobility Training', 'improve_flexibility', 'athletic', 'intense', 30, 3, 5, 'Advanced',
'Do dynamic stretching, deep mobility drills, active flexibility movements, and cooldown stretches.',
'Do advanced stretches carefully and avoid forcing your joints beyond their safe range.');
