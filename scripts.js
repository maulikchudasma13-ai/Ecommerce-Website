document.addEventListener('DOMContentLoaded', function() {
    const loginModal = document.getElementById('loginModal');
    const registerModal = document.getElementById('registerModal');
    const loginBtn = document.querySelector('.btn-login');
    const registerBtn = document.querySelector('.btn-register');
    const closeLoginBtn = document.getElementById('closeLogin');
    const closeRegisterBtn = document.getElementById('closeRegister');
    const switchToRegisterBtn = document.getElementById('switchToRegisterBtn');
    const switchToLoginBtn = document.getElementById('switchToLoginBtn');

    // Function to open a modal
    function openModal(modal) {
        modal.style.display = 'block';
    }

    // Function to close a modal
    function closeModal(modal) {
        modal.style.display = 'none';
    }

    // Open Login Modal
    if (loginBtn) {
        loginBtn.addEventListener('click', function() {
            openModal(loginModal);
        });
    }

    // Open Register Modal
    if (registerBtn) {
        registerBtn.addEventListener('click', function() {
            openModal(registerModal);
        });
    }

    // Close Login Modal
    if (closeLoginBtn) {
        closeLoginBtn.addEventListener('click', function() {
            closeModal(loginModal);
        });
    }

    // Close Register Modal
    if (closeRegisterBtn) {
        closeRegisterBtn.addEventListener('click', function() {
            closeModal(registerModal);
        });
    }

    // Switch from Login to Register modal
    if (switchToRegisterBtn) {
        switchToRegisterBtn.addEventListener('click', function(e) {
            e.preventDefault();
            closeModal(loginModal);
            openModal(registerModal);
        });
    }

    // Switch from Register to Login modal
    if (switchToLoginBtn) {
        switchToLoginBtn.addEventListener('click', function(e) {
            e.preventDefault();
            closeModal(registerModal);
            openModal(loginModal);
        });
    }

    // Close modals if user clicks outside
    window.addEventListener('click', function(event) {
        if (event.target == loginModal) {
            closeModal(loginModal);
        }
        if (event.target == registerModal) {
            closeModal(registerModal);
        }
    });

    // Toggle mobile menu
    const menuBtn = document.getElementById('menuBtn');
    const topNav = document.querySelector('.top-nav');

    if (menuBtn) {
        menuBtn.addEventListener('click', function() {
            topNav.classList.toggle('active');
        });
    }
});