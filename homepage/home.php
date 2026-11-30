<?php if (isset($_SESSION['show_success_alert'])) { ?>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      alert("Login successful!"); // Or use a modal (better)
      <?php unset($_SESSION['show_success_alert']); ?>
    });
  </script>
<?php } ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Learniverse</title>
  <link rel="stylesheet" href="../Loginform/styles.css" />
  <link rel="stylesheet" href="styles.css" />
</head>

<body>
  <header>
    <h1>Learniverse</h1>
    <nav class="home">
      <a href="home.php">Home</a>
      <a href="../Profile/profile.php">View Profile</a>
      <a href="../landingpage/index.php" onclick="return confirm('Are you sure you want to logout?')">Log out</a>
    </nav>

    <button class="panelbtn" onclick="togglePanel()">Start</button>
    <button class="toggle-mode" onclick="toggleDarkMode()">🌓</button>


  </header>
  <div class="panel" id="infoPanel">
    <h2>Welcome</h2>
    <p style="text-align: center">Choose a Topic:</p>
    <div class="action-buttons">
      <button class="btn-action2" onclick="addTopic()">+</button>
    </div>
    <button class="btn-close" onclick="hidePanel()">Close</button>
  </div>
  <div class="input-modal" id="topicInputModal">
    <div class="input-content">
      <h2>Enter a Topic Name</h2>
      <input
        type="text"
        id="topicNameInput"
        maxlength="25"
        placeholder="Max Characters: 25" />
      <div class="input-buttons">
        <button onclick="submitTopic()">Add</button>
        <button onclick="closeTopicModal()">Cancel</button>
      </div>
    </div>
  </div>

  <h1>Challenge yourself to be the better you</h1>

  <section class="hero-img">
    <!-- IMAGE SECOND -->
    <img
      src="../landingpage/image/homepagepicture.png"
      alt="Hero Image" />
  </section>

  <footer class="site-footer">
    <div class="footer-content">
      <p>&copy; 2025 Learniverse. All rights reserved.</p>
      <div class="footer-links">
        <a href="../FooterSide/privacy-policy.php">Privacy Policy</a>
        <a href="../FooterSide/terms-of-service.php">Terms of Service</a>
        <a href="../FooterSide/contact-us.php">Contact Us</a>
      </div>
    </div>
  </footer>

  <script src="script.js"></script>
  <script src="../shared/fontSize.js"></script>
</body>

</html>