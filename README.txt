FitGuide - Exercise Recommendation System PHP Version

HOW TO RUN USING WAMP OR XAMPP

1. Extract the ZIP file.
2. Copy the folder named exercise-recommendation-php.

For WAMP:
Copy it to:
C:\wamp64\www\

For XAMPP:
Copy it to:
C:\xampp\htdocs\

3. Open phpMyAdmin.
Usually:
http://localhost/phpmyadmin

4. Import the database file:
database/exercise_recommendation.sql

Important:
If you already imported the old version before, import this SQL file again.
It drops and recreates the exercises table with the new schedule fields.

5. Open the system in your browser:
http://localhost/exercise-recommendation-php/

DATABASE CONNECTION

The database connection is in:
config/db.php

Default settings:
host: localhost
database: exercise_recommendation_db
username: root
password: empty

NEW SCHEDULE INPUTS

The system now asks for:
- Minutes per session
- Days per week
- Preferred workout time

Example:
If the user selects 3 days per week, the system creates a weekly schedule using Monday, Wednesday, and Friday.

SCORING METHOD

Goal match = +3 points
Fitness level / condition match = +2 points
Preferred intensity match = +2 points
Session time fit = +2 points
Days per week fit = +2 points
Highest score = recommended exercise
