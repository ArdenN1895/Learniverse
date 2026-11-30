<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Learniverse</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="../Loginform/styles.css">
    <style>
        body {
            font-size: 16px;
        }

        .settings-container {
            max-width: 600px;
            margin: 100px auto;
            padding: 30px;
            background: #ffffff;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .settings-section {
            margin-bottom: 30px;
        }

        .settings-section h2 {
            margin-bottom: 20px;
            color: #1f2937;
        }

        .font-size-controls {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .font-size-btn {
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            background: #3b82f6;
            color: white;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .font-size-btn:hover {
            background: #2563eb;
        }

        .current-size {
            font-weight: 500;
            color: rgb(0, 0, 0);
        }

        /* Dark mode styles */
        body.dark-mode .settings-container {
            background: #181818;
        }

        body.dark-mode .settings-section h2 {
            color: #e5e7eb;
        }

        body.dark-mode .current-size {
            color: rgb(251, 251, 251);
        }
    </style>
</head>

<body>
    <header>
        <h1>Learniverse</h1>
        <nav class="home">
            <a href="home.php">Home</a>
            <a href="../Profile/profile.php">View Profile</a>
            <a href="settings.php">Settings</a>
            <a href="../landingpage/index.php">Log out</a>
        </nav>
        <button class="toggle-mode" onclick="toggleDarkMode()">🌓</button>
    </header>

    <div class="settings-container">
        <div class="settings-section">
            <h2>Font Size Settings</h2>
            <div class="font-size-controls">
                <button class="font-size-btn" onclick="FontSizeManager.decrease()">A-</button>
                <span class="current-size">Current Size: <span id="fontSizeDisplay">16px</span></span>
                <button class="font-size-btn" onclick="FontSizeManager.increase()">A+</button>
            </div>
        </div>
    </div>

    <footer class="site-footer">
        <div class="footer-content">
            <p>&copy; 2025 Learniverse. All rights reserved.</p>
            <div class="footer-links">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
                <a href="#">Contact Us</a>
            </div>
        </div>
    </footer>

    <script src="../shared/fontSize.js"></script>
    <script>
        // Dark mode toggle
        function toggleDarkMode() {
            document.body.classList.toggle('dark-mode');
            const isDark = document.body.classList.contains('dark-mode');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
        }

        // Load theme on page load
        document.addEventListener('DOMContentLoaded', () => {
            if (localStorage.getItem('theme') === 'dark') {
                document.body.classList.add('dark-mode');
            }
        });
    </script>
</body>

</html>