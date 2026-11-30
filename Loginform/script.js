// Toggle between login and register forms
document.querySelector('.register-btn').addEventListener('click', () => {
    document.querySelector('.container').classList.add('active');
});

document.querySelector('.login-btn').addEventListener('click', () => {
    document.querySelector('.container').classList.remove('active');
});

function goHome() {
  window.location.href = "../landingpage/index.php";
}