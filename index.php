<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitGuide - Exercise Recommendation System</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header class="top-nav">
        <div class="nav-inner">
            <a class="brand" href="index.php">FitGuide</a>
            <nav class="nav-links">
                <a href="#form-section">Get Plan</a>
                <a href="#how-it-works">FITT Method</a>
                <a href="#about">About</a>
            </nav>
            <a class="nav-button" href="#form-section">Get Started</a>
        </div>
    </header>

    <main class="page-wrapper">
        <section class="landing-hero" id="about">
            <div class="hero-copy">
                <p class="pill">PHP + MySQL Fitness Recommender</p>
                <h1>Your personalized exercise plan starts here.</h1>
                <p class="subtitle">
                    FitGuide recommends a workout based on your fitness goal, condition, preferred intensity, and weekly schedule using the FITT principle.
                </p>
                <div class="hero-actions">
                    <a class="primary-action" href="#form-section">Create My Plan</a>
                    <a class="secondary-action" href="#how-it-works">See How It Works</a>
                </div>
            </div>

            <div class="hero-preview" aria-label="FitGuide preview card">
                <div class="preview-badge">Best Match</div>
                <h2>Walking and Light Cardio</h2>
                <p>Beginner-friendly plan with a simple weekly schedule and safety reminder.</p>
                <div class="preview-stats">
                    <span>3 days/week</span>
                    <span>20 mins</span>
                    <span>Light</span>
                </div>
            </div>
        </section>

        <section class="content-grid" id="form-section">
            <form class="form-card" action="recommend.php" method="POST">
                <div class="section-heading">
                    <p class="pill small">User Information</p>
                    <h2>Build your fitness profile</h2>
                    <p>Answer these simple details so the system can suggest a suitable exercise plan.</p>
                </div>

                <label for="goal">Fitness Goal</label>
                <select name="goal" id="goal" required>
                    <option value="" disabled selected>Select your goal</option>
                    <option value="lose_weight">Lose Weight</option>
                    <option value="build_muscle">Build Muscle</option>
                    <option value="improve_stamina">Improve Stamina</option>
                    <option value="improve_flexibility">Improve Flexibility</option>
                </select>

                <label for="fitness_level">Fitness Level / Condition</label>
                <select name="fitness_level" id="fitness_level" required>
                    <option value="" disabled selected>Select your condition</option>
                    <option value="beginner">Beginner</option>
                    <option value="average">Average</option>
                    <option value="athletic">Athletic</option>
                    <option value="overweight">Overweight</option>
                    <option value="low_stamina">Low Stamina</option>
                </select>

                <label for="intensity">Preferred Intensity</label>
                <select name="intensity" id="intensity" required>
                    <option value="" disabled selected>Select intensity</option>
                    <option value="light">Light</option>
                    <option value="moderate">Moderate</option>
                    <option value="intense">Intense</option>
                </select>

                <div class="form-divider"><span>Schedule Details</span></div>

                <label for="schedule_minutes">Minutes Per Session</label>
                <select name="schedule_minutes" id="schedule_minutes" required>
                    <option value="" disabled selected>Select available time</option>
                    <option value="15">15 minutes</option>
                    <option value="20">20 minutes</option>
                    <option value="30">30 minutes</option>
                    <option value="45">45 minutes</option>
                    <option value="60">60 minutes</option>
                </select>

                <label for="days_per_week">How Many Days Per Week?</label>
                <select name="days_per_week" id="days_per_week" required>
                    <option value="" disabled selected>Select workout frequency</option>
                    <option value="2">2 days per week</option>
                    <option value="3">3 days per week</option>
                    <option value="4">4 days per week</option>
                    <option value="5">5 days per week</option>
                </select>

                <label for="preferred_time">Preferred Workout Time</label>
                <select name="preferred_time" id="preferred_time" required>
                    <option value="" disabled selected>Select preferred time</option>
                    <option value="morning">Morning</option>
                    <option value="afternoon">Afternoon</option>
                    <option value="evening">Evening</option>
                    <option value="flexible">Flexible / Any Time</option>
                </select>

                <button type="submit">Get Recommendation</button>
            </form>

            <aside class="info-card" id="how-it-works">
                <p class="pill small">How It Works</p>
                <h2>FITT-based recommendation</h2>
                <p>
                    Instead of a numeric score, FitGuide classifies the result as Best Match, Good Match, Modified Fit, or General Alternative.
                </p>

                <div class="fitt-list">
                    <div class="fitt-item">
                        <span>F</span>
                        <div><strong>Frequency</strong><p>Based on selected days per week.</p></div>
                    </div>
                    <div class="fitt-item">
                        <span>I</span>
                        <div><strong>Intensity</strong><p>Based on light, moderate, or intense workouts.</p></div>
                    </div>
                    <div class="fitt-item">
                        <span>T</span>
                        <div><strong>Time</strong><p>Based on minutes available per session.</p></div>
                    </div>
                    <div class="fitt-item">
                        <span>T</span>
                        <div><strong>Type</strong><p>Based on the user’s fitness goal.</p></div>
                    </div>
                </div>

                <div class="mini-example">
                    <strong>Example:</strong>
                    <p>If the user chooses 3 days per week, the system may suggest Monday, Wednesday, and Friday to allow rest days in between.</p>
                </div>
            </aside>
        </section>
    </main>

    <footer class="footer">
        <div class="footer-inner">
            <strong>FitGuide</strong>
            <span>Simple exercise recommendation system for student projects.</span>
        </div>
    </footer>
</body>
</html>
