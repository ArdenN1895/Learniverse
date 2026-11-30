/**
 * Dynamic Back Navigation Function
 * Handles back navigation based on where the user came from
 */
function goBack() {
    const referrer = document.referrer;
    const currentUrl = window.location.href;
    
    // Check if user came from a specific page
    if (referrer.includes('landingpage') || referrer.includes('landing')) {
        // User came from landing page
        window.location.href = '../landingpage/index.php';
    } else if (referrer.includes('homepage') || referrer.includes('home.php')) {
        // User came from homepage
        window.location.href = '../homepage/home.php';
    } else if (referrer.includes('Loginform') || referrer.includes('login')) {
        // User came from login page
        window.location.href = '../Loginform/index.php';
    } else if (referrer.includes('Profile')) {
        // User came from profile page
        window.location.href = '../Profile/profile.php';
    } else if (referrer.includes('admin')) {
        // User came from admin page
        window.location.href = '../admin/admin_dashboard.php';
    } else {
        // Default fallback - go to homepage
        window.location.href = '../homepage/home.php';
    }
}

/**
 * Form validation for contact form
 */
function validateContactForm() {
    const email = document.getElementById('email').value;
    const message = document.getElementById('message').value;

    if (message.length < 10) {
        alert('Please provide a more detailed message (at least 10 characters).');
        return false;
    }

    // Basic email validation
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        alert('Please enter a valid email address.');
        return false;
    }

    return true;
}

// Initialize form validation when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    const contactForm = document.querySelector('form');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            if (!validateContactForm()) {
                e.preventDefault();
            }
        });
    }
}); 