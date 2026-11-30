document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('adminLoginForm');
    const errorMessage = document.getElementById('errorMessage');
    const userModal = document.getElementById('userModal');
    const editModal = document.getElementById('editModal');
    const editForm = document.getElementById('editUserForm');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    // Close modals when clicking outside
    window.onclick = function(event) {
        if (event.target.classList.contains('modal')) {
            event.target.style.display = "none";
        }
    }

    // Handle login form submission
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(loginForm);

            fetch('admin_auth.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = 'admin_dashboard.php';
                } else {
                    errorMessage.textContent = data.message || 'Invalid credentials';
                }
            })
            .catch(error => {
                errorMessage.textContent = 'An error occurred. Please try again.';
                console.error('Error:', error);
            });
        });
    }

    // Handle edit form submission
    if (editForm) {
        editForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = {
                id: document.getElementById('editUserId').value,
                first_name: document.getElementById('editFirstName').value,
                last_name: document.getElementById('editLastName').value,
                email: document.getElementById('editEmail').value
            };

            fetch('edit_user.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': csrfToken
                },
                body: JSON.stringify(formData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('User updated successfully');
                    editModal.style.display = "none";
                    location.reload();
                } else {
                    alert(data.error || 'Failed to update user');
                }
            })
            .catch(error => {
                alert('An error occurred. Please try again.');
                console.error('Error:', error);
            });
        });
    }
});

function closeModal(modalId) {
    document.getElementById(modalId).style.display = "none";
}

function viewUserDetails(userId) {
    const userModal = document.getElementById('userModal');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    fetch(`view_user.php?id=${userId}`, {
        headers: {
            'X-CSRF-Token': csrfToken
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.error) {
            alert(data.error);
            return;
        }
        
        const detailsHtml = `
            <div class="user-details">
                <p><strong>Name:</strong> ${data.firstname} ${data.lastname}</p>
                <p><strong>Email:</strong> ${data.email}</p>
                <p><strong>Joined:</strong> ${data.created_at}</p>
                <p><strong>Topics Created:</strong> ${data.total_topics}</p>
                <p><strong>Questions Created:</strong> ${data.total_questions}</p>
                <div class="topics-section">
                    <h3>Topics</h3>
                    <ul>${data.topics.map(topic => `<li>${topic}</li>`).join('')}</ul>
                </div>
                <div class="questions-section">
                    <h3>Questions</h3>
                    <ul>${data.questions.map(question => `<li>${question}</li>`).join('')}</ul>
                </div>
            </div>
        `;
        document.getElementById('userDetails').innerHTML = detailsHtml;
        userModal.style.display = "block";
    })
    .catch(error => {
        alert('Error fetching user details');
        console.error('Error:', error);
    });
}

function editUser(userId) {
    const editModal = document.getElementById('editModal');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    fetch(`view_user.php?id=${userId}`, {
        headers: {
            'X-CSRF-Token': csrfToken
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.error) {
            alert(data.error);
            return;
        }
        
        document.getElementById('editUserId').value = userId;
        document.getElementById('editFirstName').value = data.firstname;
        document.getElementById('editLastName').value = data.lastname;
        document.getElementById('editEmail').value = data.email;
        editModal.style.display = "block";
    })
    .catch(error => {
        alert('Error fetching user details');
        console.error('Error:', error);
    });
}

function deleteUser(userId) {
    if (!confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
        return;
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    fetch('delete_user.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-Token': csrfToken
        },
        body: JSON.stringify({ id: userId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('User deleted successfully');
            location.reload();
        } else {
            alert(data.error || 'Failed to delete user');
        }
    })
    .catch(error => {
        alert('An error occurred. Please try again.');
        console.error('Error:', error);
    });
}

function closeEditModal() {
    closeModal('editModal');
} 