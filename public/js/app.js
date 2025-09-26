document.addEventListener('DOMContentLoaded', () => {
  const rutaActual = window.location.pathname;

  // 🔁 Restaurar selección previa desde localStorage solo si no estamos en Dashboard
  const rutaGuardada = localStorage.getItem('submenuSeleccionado');

  if (rutaActual.includes('/inicio/viewDashboard')) {
    // ✅ Estamos en Dashboard, forzamos selección del subItem correcto
    const linkDashboard = document.querySelector(".submenu a[href='/inicio/viewDashboard']");
    if (linkDashboard) {
      linkDashboard.classList.add('selected');

      const submenu = linkDashboard.closest('.submenu');
      submenu.style.display = 'block';
      submenu.style.opacity = 1;
      submenu.style.height = submenu.scrollHeight + 'px';

      const button = submenu.previousElementSibling;
      if (button && button.classList.contains('toggle')) {
        button.classList.add('active');
      }
    }

    // 🧹 Limpiar localStorage para evitar restauraciones incorrectas
    localStorage.removeItem('submenuSeleccionado');

  } else if (rutaGuardada) {
    // 🟡 Restaurar la ruta previa si no estamos en Dashboard
    const linkActivo = document.querySelector(`.submenu a[href='${rutaGuardada}']`);
    if (linkActivo) {
      linkActivo.classList.add('selected');

      const submenu = linkActivo.closest('.submenu');
      submenu.style.display = 'block';
      submenu.style.opacity = 1;
      submenu.style.height = submenu.scrollHeight + 'px';

      const button = submenu.previousElementSibling;
      if (button && button.classList.contains('toggle')) {
        button.classList.add('active');
      }
    }
  }

  // 🎛️ Manejo de clics en el menú lateral
  const menu = document.querySelector('.menu');
  menu.addEventListener('click', e => {
    const button = e.target.closest('.toggle');
    const link = e.target.closest('.submenu a');    

    // ▶️ Clic en botón principal (expande/cierra submenu)
    if (button) {
      const submenu = button.nextElementSibling;
      const isActive = button.classList.contains('active');

      // Cerrar todos los submenús
      document.querySelectorAll('.toggle.active').forEach(btn => {        
        btn.classList.remove('active');
        const sub = btn.nextElementSibling;
        gsap.to(sub, {
          height: 0,
          opacity: 0,
          duration: 0.3,
          onComplete: () => sub.style.display = 'none'
        });
        // ✅ Reinicia la flecha al cerrar
        const flecha = btn.querySelector('.arrow');
        if (flecha) {
          flecha.removeAttribute('style');
        }
      });
      
      // Abrir el actual si estaba cerrado
      if (!isActive) {
        button.classList.add('active');
        submenu.style.display = 'block';
        const altura = submenu.scrollHeight;
        gsap.fromTo(submenu,
          { height: 0, opacity: 0 },
          { height: altura, opacity: 1, duration: 0.3 }
        );
      }
      return;
    }

    // 🟦 Clic en enlace de submenú (seleccionar y guardar ruta)
    if (link) {
      localStorage.setItem('submenuSeleccionado', link.getAttribute('href'));

      document.querySelectorAll('.submenu li a.selected').forEach(el => el.classList.remove('selected'));
      link.classList.add('selected');
    }
  });
     
  //Confirmación al cerrar sesión
  const enlaceLogout = document.querySelector('.logout-trigger');
  if (enlaceLogout) {
    const nombreUsuario = window.nombreUsuario || 'Usuario'; // Si ya lo definiste desde PHP

    enlaceLogout.addEventListener('click', function(e) {
      e.preventDefault();
      console.log(enlaceLogout)
      Swal.fire({
        //title: `¿${rolUsuario.charAt(0).toUpperCase() + rolUsuario.slice(1)} - ${nombreUsuario}, deseas cerrar sesión?`,
        title: `¿${nombreUsuario}, deseas cerrar sesión?`,
        text: 'Tu sesión actual se cerrará y volverás al login.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, cerrar sesión',
        cancelButtonText: 'Cancelar'
      }).then(result => {
        if (result.isConfirmed) {
          window.location.href = enlaceLogout.href;
        }
      });
    });
  }
});


