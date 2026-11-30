document.addEventListener('DOMContentLoaded', function() {
    // Edit profile button functionality
    const editProfileBtn = document.getElementById('editProfileBtn');
    if (editProfileBtn) {
        editProfileBtn.addEventListener('click', function() {
            // This would open an edit modal in a real implementation
            
            // Example of what you might do:
            // window.location.href = 'edit_profile.php';
        });
    }

    // Load any additional dynamic content
    // For example, you could fetch more activities via AJAX
    // when the user scrolls to the bottom of the page
});

// If you have dark mode functionality
function toggleDarkMode() {
    document.body.classList.toggle('dark-mode');
    localStorage.setItem('theme', document.body.classList.contains('dark-mode') ? 'dark' : 'light');
}

// Check for saved theme preference
if (localStorage.getItem('theme') === 'dark') {
    document.body.classList.add('dark-mode');
}

document.getElementById('editProfileBtn').onclick = function() {
    document.getElementById('editProfileModal').style.display = 'block';
};
document.getElementById('closeEditModal').onclick = function() {
    document.getElementById('editProfileModal').style.display = 'none';
};
window.onclick = function(event) {
    var modal = document.getElementById('editProfileModal');
    if (event.target == modal) {
        modal.style.display = 'none';
    }
};