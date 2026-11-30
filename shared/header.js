// // Profile Menu Toggle Function
// function toggleProfileMenu() {
//   const menu = document.getElementById("dropdownMenu");
//   menu.classList.toggle("show");
// }

// // Close dropdown when clicking outside
// document.addEventListener('click', function(e) {
//   const profileMenu = document.querySelector('.profile-menu');
//   const dropdownMenu = document.getElementById('dropdownMenu');
  
//   if (!profileMenu.contains(e.target) && dropdownMenu.classList.contains('show')) {
//     dropdownMenu.classList.remove('show');
//   }
// });

// // Add event listener to profile button
// document.querySelector('.profile-btn').addEventListener('click', function(e) {
//   e.stopPropagation(); // Prevent the click from bubbling up to document
//   toggleProfileMenu();
// });

// // Close dropdown when clicking on menu items (optional)
// document.querySelectorAll('.dropdown-item').forEach(item => {
//   item.addEventListener('click', function() {
//     document.getElementById('dropdownMenu').classList.remove('show');
//   });
// });