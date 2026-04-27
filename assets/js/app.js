/**
 * El Faro - Lógica JavaScript del lado del cliente
 * Funcionalidades: reloj en vivo, navbar móvil, cierre de avisos
 */

document.addEventListener('DOMContentLoaded', function() {

    // ==========================================
    // RELOJ EN VIVO
    // ==========================================
    function actualizarReloj() {
        const ahora = new Date();
        const opciones = { 
            weekday: 'short', 
            year: 'numeric', 
            month: 'short', 
            day: 'numeric',
            hour: '2-digit', 
            minute: '2-digit', 
            second: '2-digit',
            hour12: false
        };
        const formato = ahora.toLocaleDateString('es-CL', opciones);

        const reloj = document.getElementById('reloj');
        if (reloj) {
            reloj.textContent = formato;
        }
    }

    // Actualizar inmediatamente y luego cada segundo
    actualizarReloj();
    setInterval(actualizarReloj, 1000);

    // ==========================================
    // NAVBAR HAMBURGUESA (Bulma)
    // ==========================================
    const burgers = document.querySelectorAll('.navbar-burger');

    burgers.forEach(burger => {
        burger.addEventListener('click', function() {
            const targetId = this.dataset.target;
            const target = document.getElementById(targetId);

            this.classList.toggle('is-active');
            if (target) {
                target.classList.toggle('is-active');
            }
        });
    });

    // ==========================================
    // CERRAR AVISO SUPERIOR
    // ==========================================
    const deleteButtons = document.querySelectorAll('.notification .delete');

    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            this.parentElement.remove();
        });
    });

    // ==========================================
    // ANIMACIÓN DE CONTADORES (efecto contador)
    // ==========================================
    function animarContador(id, valorFinal) {
        const elemento = document.getElementById(id);
        if (!elemento) return;

        let valorActual = 0;
        const incremento = Math.ceil(valorFinal / 30);
        const duracion = 800; // ms
        const intervalo = duracion / 30;

        const timer = setInterval(() => {
            valorActual += incremento;
            if (valorActual >= valorFinal) {
                valorActual = valorFinal;
                clearInterval(timer);
            }
            elemento.textContent = valorActual;
        }, intervalo);
    }

    // Ejecutar animación de contadores al cargar
    setTimeout(() => {
        const contInicio = document.getElementById('contador-inicio');
        const contDeportes = document.getElementById('contador-deportes');
        const contNegocios = document.getElementById('contador-negocios');

        if (contInicio) animarContador('contador-inicio', parseInt(contInicio.textContent) || 0);
        if (contDeportes) animarContador('contador-deportes', parseInt(contDeportes.textContent) || 0);
        if (contNegocios) animarContador('contador-negocios', parseInt(contNegocios.textContent) || 0);
    }, 500);

    // ==========================================
    // VALIDACIÓN CLIENTE DE FORMULARIOS
    // ==========================================
    const formContacto = document.querySelector('form[action*="contacto"]');
    if (formContacto) {
        formContacto.addEventListener('submit', function(e) {
            const nombre = this.querySelector('input[name="nombre"]').value.trim();
            const email = this.querySelector('input[name="email"]').value.trim();
            const mensaje = this.querySelector('textarea[name="mensaje"]').value.trim();

            if (nombre.length < 3) {
                alert('El nombre debe tener al menos 3 caracteres.');
                e.preventDefault();
                return;
            }
            if (!email.includes('@')) {
                alert('Por favor ingresa un correo válido.');
                e.preventDefault();
                return;
            }
            if (mensaje.length < 10) {
                alert('El mensaje debe tener al menos 10 caracteres.');
                e.preventDefault();
                return;
            }
        });
    }

    const formRegistro = document.querySelector('form[action*="registro"]');
    if (formRegistro) {
        formRegistro.addEventListener('submit', function(e) {
            const password = this.querySelector('input[name="password"]').value;

            if (password.length < 6) {
                alert('La contraseña debe tener al menos 6 caracteres.');
                e.preventDefault();
                return;
            }
        });
    }

    console.log('🗞️ El Faro cargado correctamente. PHP + MVC + Bulma activos.');
});

/**
 * Función global para cerrar aviso superior
 */
function cerrarAviso() {
    const aviso = document.getElementById('aviso-superior');
    if (aviso) {
        aviso.style.transition = 'opacity 0.3s ease';
        aviso.style.opacity = '0';
        setTimeout(() => aviso.remove(), 300);
    }
}
