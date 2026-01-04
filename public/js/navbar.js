document.addEventListener('DOMContentLoaded', function() {
    const navToggle = document.getElementById('nav-toggle');
    const navMenu = document.getElementById('nav-menu');
    const navbar = document.querySelector('.navbar-scroll-effect'); // Targeted selector

    // Toggle Mobile Menu
    if (navToggle && navMenu) {
        navToggle.addEventListener('click', function() {
            navMenu.classList.toggle('hidden');
        });
    }

    // Sticky Navbar Effect
    window.addEventListener('scroll', function() {
        if (window.scrollY > 10) {
            navbar.classList.add('bg-white', 'shadow-md');
            navbar.classList.remove('bg-transparent', 'text-white');
            navbar.classList.add('text-gray-800');
        } else {
            navbar.classList.remove('bg-white', 'shadow-md');
            navbar.classList.add('bg-transparent', 'text-white');
            navbar.classList.remove('text-gray-800');
        }
    });
});
