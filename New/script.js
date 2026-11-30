let customQuiz = [];
let currentQuestion = 0;
let score = 0;
let editingQuestionId = null;

function toggleQuestionType() {
  const type = document.getElementById("question-type").value;
  document.getElementById("mcq-fields").classList.toggle("hide", type !== "mcq");
  document.getElementById("id-field").classList.toggle("hide", type !== "id");
  document.getElementById("tf-field").classList.toggle("hide", type !== "tf");
}

function addQuestion() {
  const type = document.getElementById("question-type").value;
  const q = document.getElementById("user-question").value.trim();
  if (!q) return alert("Please enter a question.");

  let questionObj = {};

  if (type === "mcq") {
    const opt1 = document.getElementById("option1").value.trim();
    const opt2 = document.getElementById("option2").value.trim();
    const opt3 = document.getElementById("option3").value.trim();
    const correct = parseInt(document.getElementById("correct-answer").value.trim()) - 1;
    if (!opt1 || !opt2 || !opt3 || isNaN(correct) || correct < 0 || correct > 2) {
      return alert("Fill in all MCQ fields properly.");
    }
    questionObj = {
      type: "mcq",
      question: q,
      choices: [opt1, opt2, opt3],
      correct: correct
    };
  } else if (type === "id") {
    const answer = document.getElementById("id-answer").value.trim();
    if (!answer) return alert("Please enter the correct answer.");
    questionObj = {
      type: "id",
      question: q,
      correct: answer.toLowerCase()
    };
  } else if (type === "tf") {
    const answer = document.getElementById("tf-answer").value;
    questionObj = {
      type: "tf",
      question: q,
      choices: ["True", "False"],
      correct: answer === "true" ? 0 : 1
    };
  }

  // Get topic_id from URL
  const urlParams = new URLSearchParams(window.location.search);
  const topicId = urlParams.get('topic_id');
  if (!topicId) {
    alert('No topic selected.');
    return;
  }

  // Save the single question to the database
  fetch('save_questions.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
    },
    body: JSON.stringify({
      topic_id: topicId,
      questions: [questionObj]
    })
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      // Reset form
      document.getElementById("user-question").value = "";
      document.getElementById("option1").value = "";
      document.getElementById("option2").value = "";
      document.getElementById("option3").value = "";
      document.getElementById("correct-answer").value = "";
      document.getElementById("id-answer").value = "";
      document.getElementById("tf-answer").value = "true";
      fetchAndDisplayQuestions();
      // Reset the hide/show answers button to default (hide)
      const hideBtn = document.getElementById('hide-all-answers-btn');
      if (hideBtn) {
        hideBtn.textContent = 'Hide all answers';
        hideBtn.dataset.state = 'shown';
      }
      alert("Question added!");
    } else {
      alert(data.message || "Error saving question.");
    }
  })
  .catch(error => {
    console.error('Error:', error);
    alert("Error saving question. Please try again.");
  });
}

function shuffleArray(array) {
  for (let i = array.length - 1; i > 0; i--) {
    const j = Math.floor(Math.random() * (i + 1));
    [array[i], array[j]] = [array[j], array[i]];
  }
}

function startQuiz() {
  const urlParams = new URLSearchParams(window.location.search);
  const topicId = urlParams.get('topic_id');
  if (!topicId) {
    alert('No topic selected.');
    return;
  }

  // Fetch questions from the backend first
  fetch(`get_questions.php?topic_id=${topicId}`)
    .then(response => response.json())
    .then(data => {
      if (data.success && data.questions.length > 0) {
        // Only hide the questions list container if there are questions
        document.getElementById('questions-list-container').style.display = 'none';
        
        // Add quiz-active class to center the quiz container
        document.querySelector('.quiz-container').classList.add('quiz-active');
        
        // Convert backend questions to the format your quiz expects
        customQuiz = data.questions.map(q => {
          if (q.type === 'mcq') {
            return {
              type: 'mcq',
              question: q.question_text,
              choices: q.answer_text.choices,
              correct: q.answer_text.correct
            };
          } else if (q.type === 'tf') {
            return {
              type: 'tf',
              question: q.question_text,
              choices: ['True', 'False'],
              correct: q.answer_text.toLowerCase() === 'true' ? 0 : 1
            };
          } else {
            return {
              type: 'id',
              question: q.question_text,
              correct: q.answer_text.toLowerCase()
            };
          }
        });

        // Shuffle the questions randomly
        shuffleArray(customQuiz);

        currentQuestion = 0;
        score = 0;
        document.getElementById("question-form").classList.add("hide");
        document.getElementById("quiz-box").classList.remove("hide");
        loadQuestion();
      } else {
        alert("No questions found for this topic. Please add some questions before starting the quiz.");
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert("Error loading questions. Please try again.");
    });
}

function loadQuestion() {
  const current = customQuiz[currentQuestion];
  document.getElementById("question").textContent = current.question;

  const choicesList = document.getElementById("choices");
  const idInput = document.getElementById("id-input");
  choicesList.innerHTML = "";

  if (current.type === "mcq" || current.type === "tf") {
    idInput.classList.add("hide");
    current.choices.forEach((choice, index) => {
      const li = document.createElement("li");
      const btn = document.createElement("button");
      btn.textContent = choice;
      btn.onclick = () => selectAnswer(index);
      li.appendChild(btn);
      choicesList.appendChild(li);
    });
  } else if (current.type === "id") {
    idInput.classList.remove("hide");
    document.getElementById("id-user-answer").value = "";
  }
}

function selectAnswer(index) {
  const current = customQuiz[currentQuestion];
  if (index === current.correct) score++;
  nextQuestion();
}

function submitIdentification() {
  const userAns = document.getElementById("id-user-answer").value.trim().toLowerCase();
  const correctAns = customQuiz[currentQuestion].correct;
  if (userAns === correctAns) score++;
  nextQuestion();
}

function nextQuestion() {
  currentQuestion++;
  if (currentQuestion < customQuiz.length) {
    loadQuestion();
  } else {
    showResult();
  }
}

function showResult() {
  document.getElementById("quiz-box").classList.add("hide");
  document.getElementById("result").classList.remove("hide");
  document.getElementById("score").textContent = `${score} / ${customQuiz.length}`;
  document.getElementById('questions-list-container').style.display = '';

  // Remove quiz-active class to restore original position
  document.querySelector('.quiz-container').classList.remove('quiz-active');

  const urlParams = new URLSearchParams(window.location.search);
  const topicId = urlParams.get('topic_id');

  // ✅ Send score to backend
  fetch('submit.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
      topic_id: topicId,
      score: score,
      total_questions: customQuiz.length
    })
  })
  .then(res => res.json())
  .then(data => {
    if (!data.success) {
      console.warn("Score submission failed:", data.message);
    }
  })
  .catch(err => {
    console.error("Submit error:", err);
  });
}

function goHome() {
  window.location.href = "../homepage/home.php";
}

function playAgain() {
  // Reset quiz state
  currentQuestion = 0;
  score = 0;
  
  // Hide result and show question form
  document.getElementById("result").classList.add("hide");
  document.getElementById("question-form").classList.remove("hide");
  
  // Remove quiz-active class to restore original position
  document.querySelector('.quiz-container').classList.remove('quiz-active');
  
  // Show the questions list container again
  document.getElementById('questions-list-container').style.display = '';
}

function toggleProfileMenu() {
  const menu = document.getElementById("dropdownMenu");
  menu.classList.toggle("show");
}

// Close dropdown when clicking outside
document.addEventListener('click', function(e) {
  const profileMenu = document.querySelector('.profile-menu');
  const dropdownMenu = document.getElementById('dropdownMenu');
  
  if (!profileMenu.contains(e.target)) {
    dropdownMenu.classList.remove('show');
  }
});

// Fetch and display questions for the current topic
function fetchAndDisplayQuestions() {
  const urlParams = new URLSearchParams(window.location.search);
  const topicId = urlParams.get('topic_id');
  if (!topicId) return;

  fetch(`get_questions.php?topic_id=${topicId}`)
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        const list = document.getElementById('questions-list');
        list.innerHTML = '';
        data.questions.forEach(q => {
          const li = document.createElement('li');
          li.className = 'question-item';
          let answerDisplay = '';
          if (q.type === 'mcq') {
            answerDisplay = `<br><b>Choices:</b> ${q.answer_text.choices.join(', ')}<br><b>Correct:</b> ${q.answer_text.choices[q.answer_text.correct]}`;
          } else if (q.type === 'tf') {
            answerDisplay = `<br><b>Answer:</b> ${q.answer_text}`;
          } else {
            answerDisplay = `<br><b>Answer:</b> ${q.answer_text}`;
          }
          li.innerHTML = `
            <span class="question-text">${q.question_text}${answerDisplay}</span>
            <span class="icon-btn edit-btn" title="Edit" onclick="editQuestion(${q.id})">✏️</span>
            <span class="icon-btn delete-btn" title="Delete" onclick="deleteQuestion(${q.id})">🗑️</span>
          `;
          list.appendChild(li);
        });
      }
    });
}

// Call on page load
fetchAndDisplayQuestions();

// Stub handlers for edit/delete
window.deleteQuestion = function(id) {
  if (confirm('Delete this question?')) {
    fetch('delete_question.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ id })
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        fetchAndDisplayQuestions();
      } else {
        alert(data.message || 'Failed to delete question.');
      }
    })
    .catch(() => alert('Failed to delete question.'));
  }
}

window.editQuestion = function(id) {
  editingQuestionId = id;
  const urlParams = new URLSearchParams(window.location.search);
  const topicId = urlParams.get('topic_id');
  
  fetch(`get_questions.php?topic_id=${topicId}`)
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        const question = data.questions.find(q => q.id === id);
        if (question) {
          // Set question type
          document.getElementById("question-type").value = question.type;
          toggleQuestionType();
          
          // Set question text
          document.getElementById("user-question").value = question.question_text;
          
          // Set answers based on type
          if (question.type === 'mcq') {
            document.getElementById("option1").value = question.answer_text.choices[0];
            document.getElementById("option2").value = question.answer_text.choices[1];
            document.getElementById("option3").value = question.answer_text.choices[2];
            document.getElementById("correct-answer").value = question.answer_text.correct + 1;
          } else if (question.type === 'id') {
            document.getElementById("id-answer").value = question.answer_text;
          } else if (question.type === 'tf') {
            document.getElementById("tf-answer").value = question.answer_text.toLowerCase();
          }
          
          // Change button text
          const addButton = document.querySelector('#question-form button');
          addButton.textContent = 'Update Question';
          addButton.onclick = updateQuestion;
        }
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert("Error loading question for editing.");
    });
}

function updateQuestion() {
  const type = document.getElementById("question-type").value;
  const q = document.getElementById("user-question").value.trim();
  if (!q) return alert("Please enter a question.");

  let questionObj = {};

  if (type === "mcq") {
    const opt1 = document.getElementById("option1").value.trim();
    const opt2 = document.getElementById("option2").value.trim();
    const opt3 = document.getElementById("option3").value.trim();
    const correct = parseInt(document.getElementById("correct-answer").value.trim()) - 1;
    if (!opt1 || !opt2 || !opt3 || isNaN(correct) || correct < 0 || correct > 2) {
      return alert("Fill in all MCQ fields properly.");
    }
    questionObj = {
      type: "mcq",
      question: q,
      choices: [opt1, opt2, opt3],
      correct: correct
    };
  } else if (type === "id") {
    const answer = document.getElementById("id-answer").value.trim();
    if (!answer) return alert("Please enter the correct answer.");
    questionObj = {
      type: "id",
      question: q,
      correct: answer.toLowerCase()
    };
  } else if (type === "tf") {
    const answer = document.getElementById("tf-answer").value;
    questionObj = {
      type: "tf",
      question: q,
      choices: ["True", "False"],
      correct: answer === "true" ? 0 : 1
    };
  }

  // Get topic_id from URL
  const urlParams = new URLSearchParams(window.location.search);
  const topicId = urlParams.get('topic_id');
  if (!topicId) {
    alert('No topic selected.');
    return;
  }

  // Update the question in the database
  fetch('save_questions.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
    },
    body: JSON.stringify({
      topic_id: topicId,
      question_id: editingQuestionId,
      questions: [questionObj],
      is_update: true
    })
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      // Reset form and editing state
      resetForm();
      fetchAndDisplayQuestions();
      alert("Question updated successfully!");
    } else {
      alert(data.message || "Error updating question.");
    }
  })
  .catch(error => {
    console.error('Error:', error);
    alert("Error updating question. Please try again.");
  });
}

function resetForm() {
  document.getElementById("user-question").value = "";
  document.getElementById("option1").value = "";
  document.getElementById("option2").value = "";
  document.getElementById("option3").value = "";
  document.getElementById("correct-answer").value = "";
  document.getElementById("id-answer").value = "";
  document.getElementById("tf-answer").value = "true";
  document.getElementById("question-type").value = "mcq";
  toggleQuestionType();
  
  // Reset button
  const addButton = document.querySelector('#question-form button');
  addButton.textContent = 'Add Question';
  addButton.onclick = addQuestion;
  
  editingQuestionId = null;
}

// Toggle show/hide all correct answers in the questions list
function toggleAllCorrectAnswers() {
  const list = document.getElementById('questions-list');
  const btn = document.getElementById('hide-all-answers-btn');
  if (!list || !btn) return;
  const isHidden = btn.dataset.state === 'hidden';
  list.querySelectorAll('b').forEach(b => {
    if (b.textContent === 'Correct:' || b.textContent === 'Answer:') {
      b.style.display = isHidden ? '' : 'none';
      if (b.nextSibling) b.nextSibling.textContent = isHidden ? b.nextSibling.dataset.answerText || b.nextSibling.textContent : '';
    }
  });
  btn.textContent = isHidden ? 'Hide all answers' : 'Show all answers';
  btn.dataset.state = isHidden ? 'shown' : 'hidden';
}

document.addEventListener('DOMContentLoaded', function() {
  const hideBtn = document.getElementById('hide-all-answers-btn');
  if (hideBtn) {
    hideBtn.dataset.state = 'shown';
    // Store the original answer text in a data attribute for restoration
    const observer = new MutationObserver(() => {
      document.querySelectorAll('#questions-list b').forEach(b => {
        if ((b.textContent === 'Correct:' || b.textContent === 'Answer:') && b.nextSibling) {
          if (!b.nextSibling.dataset) b.nextSibling.dataset = {};
          b.nextSibling.dataset.answerText = b.nextSibling.textContent;
        }
      });
    });
    observer.observe(document.getElementById('questions-list'), { childList: true, subtree: true });
    hideBtn.onclick = toggleAllCorrectAnswers;
  }

  // Save as Docs functionality
  const saveBtn = document.getElementById('save-as-docs-btn');
  if (saveBtn) {
    saveBtn.onclick = function() {
      const list = document.getElementById('questions-list');
      let content = '';
      // Get topic name from URL
      const urlParams = new URLSearchParams(window.location.search);
      const topicName = urlParams.get('name') || 'Topic';
      content += topicName + '\n\n';
      list.querySelectorAll('.question-item').forEach((li, idx) => {
        const text = li.querySelector('.question-text')?.innerText || '';
        content += (idx + 1) + '. ' + text + '\n\n';
      });
      const blob = new Blob([content], { type: 'application/msword' });
      const url = URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url;
      a.download = 'questions.doc';
      document.body.appendChild(a);
      a.click();
      document.body.removeChild(a);
      URL.revokeObjectURL(url);
    };
  }

});