<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <title>Learniverse</title>

  <link rel="stylesheet" href="../homepage/styles.css" />
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="../Loginform/styles.css" />

</head>

<header>
  <h1>Learniverse</h1>
  <nav class="home">
    <a href="../homepage/home.php">Home</a>
    <a href="../Profile/profile.php">View Profile</a>
    <a href="../landingpage/index.php" onclick="return confirm('Are you sure you want to logout?')">Log out</a>
  </nav>
  <button class="toggle-mode" onclick="toggleDarkMode()">🌓</button>
</header>

<body>


  <button class="back-button" onclick="goHome()">Back</button>


  <div class="main-flex-container">
    <div class="quiz-container">
      <h1>Learniverse</h1>
      <div id="question-form">
        <select id="question-type" onchange="toggleQuestionType()">
          <option value="mcq">Multiple Choice</option>
          <option value="id">Identification</option>
          <option value="tf">True or False</option>
        </select>

        <textarea
          id="user-question"
          placeholder="Enter your question"></textarea>

        <!-- MCQ Options -->
        <div id="mcq-fields">
          <textarea id="option1" placeholder="Option 1"></textarea>
          <textarea id="option2" placeholder="Option 2"></textarea>
          <textarea id="option3" placeholder="Option 3"></textarea>
          <input
            type="number"
            id="correct-answer"
            placeholder="Correct Option Number (1-3)"
            min="1"
            max="3" />
        </div>

        <!-- Identification -->
        <div id="id-field" class="hide">
          <textarea
            id="id-answer"
            placeholder="Correct answer (identification)"></textarea>
        </div>

        <!-- True/False -->
        <div id="tf-field" class="hide">
          <select id="tf-answer">
            <option value="true">True</option>
            <option value="false">False</option>
          </select>
        </div>

        <button onclick="addQuestion()">Add Question</button>
        <button onclick="startQuiz()">Start Quiz</button>
      </div>

      <div id="quiz-box" class="hide">
        <p id="question">Question</p>
        <ul id="choices"></ul>

        <div id="id-input" class="hide">
          <input type="text" id="id-user-answer" placeholder="Your answer" />
          <button onclick="submitIdentification()">Submit</button>
        </div>
      </div>

      <div id="result" class="hide">
        <h2>Your Score: <span id="score"></span></h2>
        <button onclick="playAgain()">Play Again</button>
      </div>
    </div>

    <div id="questions-list-container">
      <h2>Questions for this Topic</h2>
      <div style="display: flex; gap: 10px; align-items: center; margin-bottom: 10px;">
        <button id="save-as-docs-btn">Save as Docs</button>
        <button id="hide-all-answers-btn">Hide all answers</button>
      </div>
      <ul id="questions-list"></ul>
    </div>
  </div>

  <script src="script.js"></script>
  <script src="../homepage/script.js"></script>
  <script src="../shared/fontSize.js"></script>
</body>

</html>