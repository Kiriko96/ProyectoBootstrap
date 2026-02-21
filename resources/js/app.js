import './bootstrap';
console.log("¡El nuevo sistema Nexus está activo!");
window.addEventListener('scroll', () => {
    const nav = document.querySelector('.navbar');
    if (window.scrollY > 50) {
        nav.classList.add('glass-nav');
    } else {
        nav.classList.remove('glass-nav');
    }
});