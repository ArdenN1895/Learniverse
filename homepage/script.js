const toggleBtn = document.querySelector('.toggle-mode');
const panelBtn = document.querySelector('.panelbtn');
const panel = document.querySelector('.panel');
const closeBtn = document.querySelector('.btn-close');
const topicPanel = document.getElementById("topicPanel");
const infoPanel = document.getElementById("infoPanel");

// Load theme on page load
document.addEventListener('DOMContentLoaded', () => {
  if (localStorage.getItem('theme') === 'dark') {
    document.body.classList.add('dark-mode');
  }
  
  // Load topics
  loadTopics();
});

// Toggle dark mode and save preference
toggleBtn.addEventListener('click', () => {
  document.body.classList.toggle('dark-mode');
  const isDark = document.body.classList.contains('dark-mode');
  localStorage.setItem('theme', isDark ? 'dark' : 'light');
});

// Show main panel
panelBtn.addEventListener('click', () => {
  panel.style.display = 'flex';
  panel.classList.remove('slideOut');
  panel.classList.add('slideIn');
});

// Hide main panel
closeBtn.addEventListener('click', () => {
  panel.style.display = 'none';
});

// Show topic panel
function showTopicPanel() {
  if (infoPanel) infoPanel.style.display = "none";
  if (topicPanel) topicPanel.style.display = "flex";
}

// Close topic panel
function closeTopicPanel() {
  if (topicPanel) topicPanel.style.display = "none";
  if (infoPanel) infoPanel.style.display = "flex";
}

function addTopic() {
  document.getElementById("topicInputModal").style.display = "flex";
  document.getElementById("topicNameInput").value = ""; // Clear input
  document.getElementById("topicNameInput").focus();
  
  // Reset the submit button to its original state for adding topics
  const submitBtn = document.querySelector("#topicInputModal .input-buttons button[onclick='submitTopic()']");
  if (submitBtn) {
    submitBtn.textContent = "Add";
    submitBtn.onclick = submitTopic;
  }
}

function closeTopicModal() {
  document.getElementById("topicInputModal").style.display = "none";
  
  // Reset the submit button to its original state
  const submitBtn = document.querySelector("#topicInputModal .input-buttons button");
  if (submitBtn) {
    submitBtn.textContent = "Add";
    submitBtn.onclick = submitTopic;
  }
}

function submitTopic() {
  const topicName = document.getElementById("topicNameInput").value.trim();

  if (topicName !== "") {
    // Send topic creation request to server
    fetch('create_topic.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({ topicName: topicName })
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        closeTopicModal();
        loadTopics(); // This will reload the topics and show the edit/delete buttons
      } else {
        alert(data.message || "Error creating topic");
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert("Error creating topic. Please try again.");
    });
  } else {
    alert("Topic name cannot be empty.");
  }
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

function loadTopics() {
  fetch('load_topics.php')
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        const container = document.querySelector(".action-buttons");
        const addButton = container.querySelector(".btn-action2");
        
        // Clear existing topic containers
        const existingContainers = container.querySelectorAll(".topic-container");
        existingContainers.forEach(container => container.remove());
        
        // Add topic buttons
        data.topics.forEach(topic => {
          const topicContainer = document.createElement("div");
          topicContainer.className = "topic-container";
          
          const newButton = document.createElement("button");
          newButton.className = "btn-action1";
          newButton.textContent = topic.title;
          
          // Use topic.id in the URL
          const url = `../New/index.php?topic_id=${topic.id}&name=${encodeURIComponent(topic.title)}`;
          newButton.onclick = () => {
            window.location.href = url;
          };

          // Create edit button
          const editButton = document.createElement("button");
          editButton.className = "btn-edit";
          editButton.innerHTML = "✏️";
          editButton.onclick = (e) => {
            e.stopPropagation();
            editTopic(topic.id, topic.title);
          };

          // Create delete button
          const deleteButton = document.createElement("button");
          deleteButton.className = "btn-delete";
          deleteButton.innerHTML = "🗑️";
          deleteButton.onclick = (e) => {
            e.stopPropagation();
            deleteTopic(topic.id, topic.title);
          };
          
          topicContainer.appendChild(newButton);
          topicContainer.appendChild(editButton);
          topicContainer.appendChild(deleteButton);
          container.insertBefore(topicContainer, addButton);
        });
      } else {
        console.error('Error loading topics:', data.message);
      }
    })
    .catch(error => {
      console.error('Error:', error);
    });
}

function editTopic(topicId, currentTitle) {
  // Show edit modal
  document.getElementById("topicInputModal").style.display = "flex";
  const input = document.getElementById("topicNameInput");
  input.value = currentTitle;
  input.focus();

  // Store topic ID for the update
  input.dataset.topicId = topicId;

  // Change submit button text
  const submitBtn = document.querySelector("#topicInputModal .input-buttons button[onclick='submitTopic()']");
  submitBtn.textContent = "Update Topic";
  submitBtn.onclick = () => submitTopicEdit(topicId);
}

function submitTopicEdit(topicId) {
  const topicName = document.getElementById("topicNameInput").value.trim();

  if (topicName !== "") {
    // Send topic update request to server
    fetch('edit_topic.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({ 
        topicId: topicId,
        topicName: topicName 
      })
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        closeTopicModal();
        loadTopics(); // Reload topics to show the update
        
        // Reset the submit button to its original state
        const submitBtn = document.querySelector("#topicInputModal .input-buttons button");
        if (submitBtn) {
          submitBtn.textContent = "Add";
          submitBtn.onclick = submitTopic;
        }
      } else {
        alert(data.message || "Error updating topic");
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert("Error updating topic. Please try again.");
    });
  } else {
    alert("Topic name cannot be empty.");
  }
}

function deleteTopic(topicId, topicName) {
  if (confirm(`Are you sure you want to delete the topic "${topicName}"? This action cannot be undone.`)) {
    fetch('delete_topic.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({ topicId: topicId })
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        loadTopics(); // Reload topics to show the deletion
      } else {
        alert(data.message || "Error deleting topic");
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert("Error deleting topic. Please try again.");
    });
  }
}

