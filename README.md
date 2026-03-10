COMP1230 Quiz Application
📌 Introduction

This is a web-based quiz application designed for the COMP1230 course.
It allows users to:

Select a category of questions (Programming Languages, Web Development, Computer Hardware).

View multiple-choice questions dynamically.

Select answers and submit to see immediate feedback.

The app is built using PHP for backend data and JavaScript/HTML/CSS for the frontend interactivity.

🛠 Technology Stack

PHP – to store quiz data in arrays.

JavaScript – for dynamic quiz rendering, answer selection, and feedback.

HTML & CSS – for layout and styling.


🎯 Features

Category Selection

Users can choose a category from a dropdown menu.

Only questions from the selected category are displayed.

Dynamic Quiz Rendering

Questions and multiple-choice answers are generated dynamically using JavaScript.

Answer Selection

Users can click on answers to select them.

Selected answers are highlighted.

Immediate Feedback

After clicking "Submit" for a question, correct answers are highlighted in green.

Incorrect selections are highlighted in red.

💻 How to Run

Install a local PHP server (XAMPP, MAMP, or PHP built-in server).

Place the project folder in your server directory (htdocs for XAMPP).

Open index.php in your browser.

Select a category and start the quiz.

📖 Notes

Currently, the quiz data is stored in PHP arrays.

You can extend the app by saving quiz results or adding more categories.

📌 Future Improvements

Add score tracking and total result at the end of the quiz.

Use JSON or database storage instead of PHP arrays.

Improve UI/UX with better styling and animations.

Add timer for each quiz question.
