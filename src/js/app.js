const API_URL = "http://localhost:3000";

const mobileMenuBtn = document.querySelector('#mobile-menu');
const sidebar = document.querySelector('.sidebar');
const cerrarMenuBtn = document.querySelector('#cerrar-menu');

if(mobileMenuBtn) {
    mobileMenuBtn.addEventListener('click', function() {
        sidebar.classList.add('mostrar');
    });
}

window.addEventListener('resize', function() {
    if(document.body.clientWidth >= 768) {
        sidebar.classList.remove('mostrar');
    }
});

if(cerrarMenuBtn) {
    cerrarMenuBtn.addEventListener('click', function() {
        sidebar.classList.remove('mostrar');
    });
}