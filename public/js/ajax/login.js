document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('form-loguear-usuario');
  const modal = document.getElementById('modal-password');
  const btnPassword = document.getElementById('btn-validar-password');
  const tituloLogin = document.getElementById('titulo_login');
  const inputCodigo = document.getElementById('codigo_especial');
  const inputPassword = document.getElementById('login_password');

  let codigoValido = '';

  //Paso 1: Validar código especial
  form.addEventListener('submit', e => {
    e.preventDefault();
    const codigo = inputCodigo.value.trim();

    fetch('/validarCodigoLogin', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
      body: `codigo_especial=${encodeURIComponent(codigo)}`,     
      credentials: 'same-origin'      
    })
    .then(res => res.json())
    .then(data => {
      try {
        if (data.success) {          
          // Si el código es valido, ocultar el formulario y mostrar el modal
          Swal.fire({
            title: 'Código válido',
            text: 'Por favor, ingrese su contrase?a',
            icon: 'success',
            timer: 2000,
            showConfirmButton: false
          });
          // Guardar el codigo valido para usarlo en la validacion de contrase?a
          codigoValido = codigo;
          inputCodigo.value = ''; // Limpiar el campo de codigo
          inputCodigo.disabled = true; // Deshabilitar el campo de código
          inputPassword.disabled = false; // Habilitar el campo de contraseña
          inputPassword.placeholder = 'Ingrese su contraseña';
          inputPassword.focus();          
          form.style.display = "none";
          tituloLogin.style.visibility = "hidden";
          modal.style.opacity = '0';
          modal.style.display = 'flex'; // Mostrar el modal
          // Limpiar el campo de contrase?a
          inputPassword.value = '';
          // Focalizar el campo de contrase?a
          inputPassword.focus();
          // Aplicar animacion de fade-in al modal
          setTimeout(() => {
            modal.style.opacity = '1'; 
          }, 10);
        } else {
          Swal.fire('Error', data.mensaje, 'error');
          inputCodigo.focus();
          console.log(codigo)
          console.log(data.success) 
        }
      } catch (error) {
        console.error('Error al procesar la respuesta:', error);
        Swal.fire('Error', 'Ocurrió un error al procesar la respuesta del servidor.', 'error');
      }
    });
  });

  //Paso 2: Validar contrase?a
  btnPassword.addEventListener('click', () => {
    const password = inputPassword.value.trim();

    fetch('/validarPassword', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
      //SOLO PARA APROBAR
      //body: `password=TEST`,
      body: `password=${encodeURIComponent(password)}`,      
      credentials: 'same-origin'
    })
    .then(res => res.json())
    //SOLO PARA PROBAR 
    //.then(data => console.log("?TEST SESSION:", data));
    .then(data => {
      if (data.success) {
        Swal.fire({
          title: `Bienvenido ${data.nombre}!`,
          text: 'Acceso autorizado',
          icon: 'success',
          timer: 2000,
          showConfirmButton: false
        }).then(() => {
          window.location.href = '/inicio/viewInicio';
        });
      } else {
        Swal.fire('Error', data.mensaje, 'error');
        inputPassword.focus();
      }
    });    
  });
});
