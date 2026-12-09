const boton = document.getElementById("menu-btn");
const menu = document.getElementById("menu");
const cerrar = document.getElementById("cerrar-menu");

// Abrir menú
boton.addEventListener("click", () => {
    menu.classList.add("activo");
});

// Cerrar con la X
cerrar.addEventListener("click", () => {
    menu.classList.remove("activo");
});

// Cerrar al hacer clic en cualquier opción
const enlaces = document.querySelectorAll(".menu-lateral a");

enlaces.forEach(enlace => {
    enlace.addEventListener("click", () => {
        menu.classList.remove("activo");
    });
});

// Cerrar al hacer clic fuera del menú
document.addEventListener("click", (e) => {

    if (
        !menu.contains(e.target) &&
        !boton.contains(e.target)
    ) {
        menu.classList.remove("activo");
    }

});

function moverSlider(direccion) {
    const slider = document.querySelector('.slider');
    const imagenes = slider.querySelectorAll('img');

    const ancho = imagenes[0].offsetWidth;
    let indice = Math.round(slider.scrollLeft / ancho);

    indice += direccion;

    // Permite volver al inicio o al final
    if (indice >= imagenes.length) {
        indice = 0;
    }

    if (indice < 0) {
        indice = imagenes.length - 1;
    }

    slider.scrollTo({
        left: imagenes[indice].offsetLeft - slider.offsetLeft,
        behavior: 'smooth'
    });
}


const btnSugerencias = document.getElementById("btnSugerencias");
const modalSugerencias = document.getElementById("modalSugerencias");
const closeSugerencias = document.getElementById("closeSugerencias");

// Abrir formulario
btnSugerencias.addEventListener("click", () => {
    modalSugerencias.hidden = false;
    modalSugerencias.setAttribute("aria-hidden", "false");
});

// Cerrar formulario
function cerrarSugerencias() {
    modalSugerencias.hidden = true;
    modalSugerencias.setAttribute("aria-hidden", "true");
}

closeSugerencias.addEventListener("click", cerrarSugerencias);

// Cerrar al hacer clic fuera del formulario
modalSugerencias.addEventListener("click", (e) => {
    if (e.target === modalSugerencias) {
        cerrarSugerencias();
    }
});

// Cerrar con la tecla Escape
document.addEventListener("keydown", (e) => {
    if (e.key === "Escape" && !modalSugerencias.hidden) {
        cerrarSugerencias();
    }
});
