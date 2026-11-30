<?php
include_once 'auth_check.php';

// Initialize variables
$user = [];
$topics = ['topic_count' => 0];
$questions = ['question_count' => 0];
$activities = [];
$member_since = 'Recently';

// Get user data
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT first_name, last_name, email, created_at FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// Handle member since date
if (!empty($user['created_at'])) {
    try {
        $date = new DateTime($user['created_at']);
        $member_since = $date->format('F Y');
    } catch (Exception $e) {
        error_log("Date formatting error: " . $e->getMessage());
        $member_since = $user['created_at'];
    }
}

// Get user's topics count
$stmt = $conn->prepare("SELECT COUNT(*) as topic_count FROM topics WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$topics = $result->fetch_assoc();
$stmt->close();

// Get user's questions count
$stmt = $conn->prepare("SELECT COUNT(*) as question_count FROM questions WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$questions = $result->fetch_assoc();
$stmt->close();

// Calculate accuracy rate based on quiz scores
$accuracy_rate = 0;

$stmt = $conn->prepare("SELECT SUM(score) as total_score, COUNT(*) as quiz_count FROM quiz_results WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$quiz_data = $result->fetch_assoc();
$stmt->close();

$stmt = $conn->prepare("SELECT SUM(total_questions) as total_questions FROM quiz_results WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$total_data = $result->fetch_assoc();
$stmt->close();

$total_questions = $total_data['total_questions'] ?? 0;
$total_score = $quiz_data['total_score'] ?? 0;

if ($total_questions > 0) {
    $accuracy_rate = round(($total_score / $total_questions) * 100, 1);
}

// Get recent activities
$query = "
    (SELECT 'topic' as type, title as text, created_at FROM topics WHERE user_id = ? ORDER BY created_at DESC LIMIT 3)
    UNION ALL
    (SELECT 'question' as type, question_text as text, created_at FROM questions WHERE user_id = ? ORDER BY created_at DESC LIMIT 3)
    ORDER BY created_at DESC LIMIT 5
";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $user_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$activities = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_profile'])) {
    $new_first = trim($_POST['first_name']);
    $new_last = trim($_POST['last_name']);
    $new_email = trim($_POST['email']);

    // Basic validation
    if ($new_first && $new_last && filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        $stmt = $conn->prepare("UPDATE users SET first_name = ?, last_name = ?, email = ? WHERE id = ?");
        $stmt->bind_param("sssi", $new_first, $new_last, $new_email, $user_id);
        if ($stmt->execute()) {
            header("Location: profile.php?updated=1");
            exit;
        } else {
            $error = "Failed to update profile.";
        }
        $stmt->close();
    } else {
        $error = "Please fill all fields with valid data.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile | Learniverse</title>
    <link rel="stylesheet" href="../Loginform/styles.css" />
    <link rel="stylesheet" href="profile.css">
</head>


<body>

    <header>
        <h1>Learniverse</h1>
        <nav class="home">
            <a href="../homepage/home.php">Home</a>
            <a href="../Profile/profile.php">View Profile</a>
            <a href="../landingpage/index.php" onclick="return confirm('Are you sure you want to logout?')">Log out</a>
        </nav>

        <button class="toggle-mode" onclick="toggleDarkMode()">🌓</button>

    </header>

    <div class="main-content">

        <div class="box-container">
            <div class="profile-container">
                <div class="profile-header">
                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($user['first_name'] . '+' . $user['last_name']) ?>&background=4361ee&color=fff&size=150"
                        alt="Profile" class="profile-avatar">
                    <div class="profile-details">
                        <h1 class="Name"><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></h1>
                        <div class="profile-meta">
                            <span><?= htmlspecialchars($user['email']) ?></span>
                            <span>•</span>
                            <span>Member since <?= htmlspecialchars($member_since) ?></span>
                        </div>
                        <span class="badge">Active Learner</span>
                        <button class="edit-btn" id="editProfileBtn">Edit Profile</button>
                    </div>
                </div>

                <h2 class="section-title">My Learning Stats</h2>
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-value"><?= $topics['topic_count'] ?></div>
                        <div class="stat-label">Topics Created</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value"><?= $questions['question_count'] ?></div>
                        <div class="stat-label">Questions Added</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value"><?= $accuracy_rate ?><span class="accuracy-percent">%</span></div>
                        <div class="stat-label">Accuracy Rate</div>
                    </div>
                </div>

                <h2 class="section-title">Recent Activity</h2>
                <div class="activity-list">
                    <?php foreach ($activities as $activity): ?>
                        <div class="activity-item">
                            <div class="activity-icon">
                                <?= $activity['type'] === 'topic' ? '📚' : '❓' ?>
                            </div>
                            <div class="activity-content">
                                <div class="activity-title">
                                    <?= $activity['type'] === 'topic'
                                        ? 'Created topic: ' . htmlspecialchars($activity['text'])
                                        : 'Added question: ' . htmlspecialchars(substr($activity['text'], 0, 50)) . '...' ?>
                                </div>
                                <div class="activity-time">
                                    <?= date('M j, Y g:i a', strtotime($activity['created_at'])) ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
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

    <!-- Edit Profile Modal -->
    <div id="editProfileModal" class="modal" style="display:none;">
        <div class="modal-content">
            <span class="close" id="closeEditModal">&times;</span>
            <h2>Edit Profile</h2>
            <form id="editProfileForm" method="POST" action="profile.php">
                <label for="first_name">First Name:</label>
                <input type="text" name="first_name" id="first_name" value="<?= htmlspecialchars($user['first_name']) ?>" required>
                <label for="last_name">Last Name:</label>
                <input type="text" name="last_name" id="last_name" value="<?= htmlspecialchars($user['last_name']) ?>" required>
                <label for="email">Email:</label>
                <input type="email" name="email" id="email" value="<?= htmlspecialchars($user['email']) ?>" required>
                <button type="submit" name="save_profile">Save Changes</button>
            </form>
        </div>
    </div>

    <script src="profile.js"></script>
    <script src="../shared/fontSize.js"></script>
</body>

</html>