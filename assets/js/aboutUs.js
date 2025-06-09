// Activating Mobile Menu
const showMenu = (toggleId, navId) => {
    const toggle = document.getElementById(toggleId);
    const nav = document.getElementById(navId);

    if (toggle && nav) {
        toggle.addEventListener('click', () => {
            nav.classList.toggle('show'); 
        });
    }
}

showMenu('nav-toggle', 'nav-menu');

// Toggling Menu by clicking in mobile menu links
const navLink = document.querySelectorAll('.nav-link');

function linkAction() {
    navLink.forEach(n => n.classList.remove('active'));
    this.classList.add('active');

    const navMenu = document.getElementById('nav-menu');
    navMenu.classList.remove('show');
}

navLink.forEach(n => n.addEventListener('click', linkAction));

// Changing Active Menu section while scrolling
const sections = document.querySelectorAll('section[id]');
window.addEventListener('scroll', scrollActive);

function scrollActive() {
    const scrollY = window.pageYOffset;

    sections.forEach(current => {
        const sectionHeight = current.offsetHeight;
        const sectionTop = current.offsetTop - 50; 
        const sectionId = current.getAttribute('id');

        if (scrollY > sectionTop && scrollY <= sectionTop + sectionHeight) {
            document.querySelector('.nav-menu a[href*=' + sectionId + ']').classList.add('active');
        } else {
            document.querySelector('.nav-menu a[href*=' + sectionId + ']').classList.remove('active');
        }
    });
}

// Scroll Reveal Settings (Visual Effects)
const sr = ScrollReveal({
    origin: 'top',
    distance: '80px',
    duration: 2000,
    reset: true
});

sr.reveal('.home-title', {});
sr.reveal('.home-scroll', {delay: 100});
sr.reveal('.home-img', {origin: 'right', delay: 200});

sr.reveal('.about-img', {delay: 250});
sr.reveal('.about-subtitle', {delay: 150});
sr.reveal('.about-profession', {delay: 200});
sr.reveal('.about-text', {delay: 250});
sr.reveal('.about-social-icon', {delay: 300, interval: 100});

sr.reveal('.skills-subtitle', {});
sr.reveal('.skills-name', {distance: '20px', delay: 25, interval: 50});
sr.reveal('.skills-img', {delay: 200});

sr.reveal('.portfolio-img', {interval: 100});

sr.reveal('.contact-subtitle', {});
sr.reveal('.contact-text', {interval: 100});
sr.reveal('.contact-input', {delay: 200});
sr.reveal('.contact-button', {delay: 300});
