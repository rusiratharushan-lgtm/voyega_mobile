// Wait for DOM to load
document.addEventListener('DOMContentLoaded', function() {
    
    // Login/Register form toggle
    const wrapper = document.querySelector('.wrapper');
    const loginLink = document.querySelector('.login-link');
    const registerLink = document.querySelector('.register-link');
    const closeIcon = document.querySelector('.icon-close');
    
    if (registerLink) {
        registerLink.addEventListener('click', function(e) {
            e.preventDefault();
            if (wrapper) {
                wrapper.classList.add('active');
            }
        });
    }
    
    if (loginLink) {
        loginLink.addEventListener('click', function(e) {
            e.preventDefault();
            if (wrapper) {
                wrapper.classList.remove('active');
            }
        });
    }
    
    if (closeIcon) {
        closeIcon.addEventListener('click', function() {
            window.location.href = 'index.html';
        });
    }
    
    // Home button functionality for index.html
    const homeBtn = document.getElementById('homeBtn');
    const dashboardContent = document.getElementById('dashboardContent');
    const welcomeContent = document.getElementById('welcomeContent');
    
    if (homeBtn && dashboardContent && welcomeContent) {
        homeBtn.addEventListener('click', function(e) {
            e.preventDefault();
            dashboardContent.style.display = 'block';
            welcomeContent.style.display = 'none';
            
            // Update active class
            document.querySelectorAll('.nav-link').forEach(link => {
                link.classList.remove('active');
            });
            homeBtn.classList.add('active');
        });
    }
    
    // Logo double-click to show welcome content
    const logo = document.querySelector('.logo');
    if (logo && dashboardContent && welcomeContent) {
        logo.addEventListener('dblclick', function() {
            dashboardContent.style.display = 'none';
            welcomeContent.style.display = 'block';
        });
    }
    
    // Set active nav link based on current page
    const currentPage = window.location.pathname.split('/').pop();
    document.querySelectorAll('.nav-link').forEach(link => {
        const linkPage = link.getAttribute('href');
        if (linkPage === currentPage) {
            link.classList.add('active');
        }
    });
});