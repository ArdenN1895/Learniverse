<?php
session_start();
require_once('../Loginform/db.php');

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true || !isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

// Generate CSRF token if not exists
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Fetch users data with improved query
$query = "SELECT 
            u.*, 
            COUNT(DISTINCT t.id) as total_topics,
            COUNT(DISTINCT q.id) as total_questions,
            u.created_at
          FROM users u
          LEFT JOIN topics t ON u.id = t.user_id
          LEFT JOIN questions q ON u.id = q.user_id
          GROUP BY u.id
          ORDER BY u.created_at DESC";

$result = mysqli_query($conn, $query);

if (!$result) {
    die("Error fetching users: " . mysqli_error($conn));
}

// Get total counts for summary
$total_users = mysqli_num_rows($result);
$total_topics = 0;
$total_questions = 0;
$users_data = [];

while ($row = mysqli_fetch_assoc($result)) {
    $users_data[] = $row;
    $total_topics += $row['total_topics'];
    $total_questions += $row['total_questions'];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo $_SESSION['csrf_token']; ?>">
    <title>Admin Dashboard - Learniverse</title>
    <link rel="stylesheet" href="admin_styles.css">
</head>

<body>
    <div class="page-wrapper">

        <div class="admin-dashboard">
            <header>
                <h1>Learniverse Admin</h1>
                <div class="header-actions">
                    <a href="../Loginform/index.php" class="logout-btn" onclick="return confirm('Are you sure you want to logout?')">Logout</a>
                </div>
            </header>

            <main>
                <!-- Summary Section -->
                <section class="summary-cards">
                    <div class="summary-card">
                        <h3>Total Users</h3>
                        <p class="count"><?php echo $total_users; ?></p>
                    </div>
                    <div class="summary-card">
                        <h3>Total Topics</h3>
                        <p class="count"><?php echo $total_topics; ?></p>
                    </div>
                    <div class="summary-card">
                        <h3>Total Questions</h3>
                        <p class="count"><?php echo $total_questions; ?></p>
                    </div>
                </section>

                <!-- Users List Section -->
                <section class="users-list">
                    <h2>Users Overview</h2>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>First Name</th>
                                    <th>Last Name</th>
                                    <th>Email</th>
                                    <th>Topics Created</th>
                                    <th>Questions Created</th>
                                    <th>Account Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users_data as $user): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($user['first_name']); ?></td>
                                        <td><?php echo htmlspecialchars($user['last_name']); ?></td>
                                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                                        <td><?php echo (int)$user['total_topics']; ?></td>
                                        <td><?php echo (int)$user['total_questions']; ?></td>
                                        <td><?php echo date('Y-m-d H:i', strtotime($user['created_at'])); ?></td>
                                        <td class="actions">
                                            <button class="view-btn" onclick="viewUserDetails(<?php echo $user['id']; ?>)">View</button>
                                            <button class="edit-btn" onclick="editUser(<?php echo $user['id']; ?>)">Edit</button>
                                            <button class="delete-btn" onclick="deleteUser(<?php echo $user['id']; ?>)">Delete</button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </section>
            </main>

            <!-- User Details Modal -->
            <div id="userModal" class="modal">
                <div class="modal-content">
                    <span class="close" onclick="closeModal('userModal')">&times;</span>
                    <h2>User Details</h2>
                    <div id="userDetails"></div>
                </div>
            </div>

            <!-- Edit User Modal -->
            <div id="editModal" class="modal">
                <div class="modal-content">
                    <span class="close" onclick="closeEditModal()">&times;</span>
                    <h2>Edit User</h2>
                    <form id="editUserForm">
                        <input type="hidden" id="editUserId" name="id">
                        <div class="form-group">
                            <label for="editFirstName">First Name:</label>
                            <input type="text" id="editFirstName" name="first_name" required>
                        </div>
                        <div class="form-group">
                            <label for="editLastName">Last Name:</label>
                            <input type="text" id="editLastName" name="last_name" required>
                        </div>
                        <div class="form-group">
                            <label for="editEmail">Email:</label>
                            <input type="email" id="editEmail" name="email" required>
                        </div>
                        <button type="submit" class="save-btn">Save Changes</button>
                    </form>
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

    <script>
        // Add CSRF token to all AJAX requests
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    </script>
    <script src="admin_script.js"></script>
</body>

</html>