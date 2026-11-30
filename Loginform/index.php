<?php
session_start();
// Check for URL alert parameter first, then session alert
$alert = null;
if (isset($_GET['alert'])) {
  $alert = json_decode(urldecode($_GET['alert']), true);
} elseif (isset($_SESSION['alert'])) {
  $alert = $_SESSION['alert'];
  unset($_SESSION['alert']); // Clear after reading
}

// Check if we should show the register form by default
$showRegisterForm = isset($_GET['form']) && $_GET['form'] === 'register';
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Student Reviewer</title>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
  <link
    href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css"
    rel="stylesheet" />
  <link rel="stylesheet" href="styles.css" />
</head>

<body>
  <button class="back-button-home" onclick="goHome()">Back</button>
  <div class="container <?php echo $showRegisterForm ? 'active' : ''; ?>">
    <div class="form-box login">
      <form action="login.php" method="POST">
        <h1>Login</h1>
        <div class="input-box">
          <input type="email" name="email" placeholder="Email" required />
          <i class="bx bxs-envelope"></i>
        </div>
        <div class="input-box">
          <input
            type="password"
            name="password"
            id="loginPassword"
            placeholder="Password"
            required />
          <i class="bx bx-hide show-hide" onclick="togglePassword('loginPassword', this)"></i>
        </div>
        <div class="forgot-link">
          <a href="#">Forgot password?</a>
        </div>
        <button type="submit" class="btn">Login</button>
      </form>
    </div>
    <div class="form-box register">
      <form action="register.php" method="POST">
        <h1>Registration</h1>
        <div class="input-box">
          <input
            type="text"
            name="first_name"
            placeholder="First Name"
            required />
          <i class="bx bxs-user"></i>
        </div>
        <div class="input-box">
          <input
            type="text"
            name="last_name"
            placeholder="Last Name"
            required />
          <i class="bx bxs-user"></i>
        </div>
        <div class="input-box">
          <input type="email" name="email" placeholder="Email" required />
          <i class="bx bxs-envelope"></i>
        </div>
        <div class="input-box">
          <input
            type="password"
            name="password"
            id="registerPassword"
            placeholder="Password"
            required />
          <i class="bx bx-hide show-hide" onclick="togglePassword('registerPassword', this)"></i>
        </div>
        <div class="input-box">
          <input
            type="password"
            name="confirm_password"
            id="confirmPassword"
            placeholder="Confirm Password"
            required />
          <i class="bx bx-hide show-hide" onclick="togglePassword('confirmPassword', this)"></i>
        </div>
        <button type="submit" class="btn">Register</button>
      </form>
    </div>
    <div class="toggle-box">
      <div class="toggle-panel toggle-left">
        <h1>Welcome Back!</h1>
        <p>Don't have an account?</p>
        <button class="btn register-btn">Register</button>
      </div>
      <div class="toggle-panel toggle-right">
        <h1>Hello, Welcome</h1>
        <p>Already have an account?</p>
        <button class="btn login-btn">Login</button>
      </div>
    </div>
  </div>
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

  <script>
    function togglePassword(inputId, icon) {
      const passwordInput = document.getElementById(inputId);
      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        icon.classList.remove('bx-hide');
        icon.classList.add('bx-show');
      } else {
        passwordInput.type = 'password';
        icon.classList.remove('bx-show');
        icon.classList.add('bx-hide');
      }
    }
  </script>
  <script src="script.js"></script>
  <?php if ($alert): ?>
    <script>
      Swal.fire({
        title: '<?php echo $alert['type'] === 'success' ? 'Success!' : 'Error!'; ?>',
        text: '<?php echo $alert['message']; ?>',
        icon: '<?php echo $alert['type']; ?>',
        confirmButtonColor: '#4CAF50',
        confirmButtonText: 'OK'
      });
    </script>
  <?php endif; ?>
</body>

</html>