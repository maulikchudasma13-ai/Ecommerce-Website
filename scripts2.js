document.addEventListener('DOMContentLoaded', function() {
  const menuBtn = document.getElementById('menuBtn');
  const topNav = document.querySelector('.top-nav');

  if (menuBtn && topNav) {
    menuBtn.addEventListener('click', function() {
      // This line correctly toggles the 'active' class on the navigation
      topNav.classList.toggle('active');
    });
  }
  // Other JavaScript logic for modals, cart, etc.
});