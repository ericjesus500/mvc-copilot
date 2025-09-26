// 🔄 Cargar tabla de usuarios al iniciar o luego de registrar/eliminar
async function cargarUsuarios() {
  try {    
    const res = await fetch('listarUsuarios', {
      headers: { 'X-Requested-With': 'XMLHttpRequest' }
    });
    //SOLO PARA PRUEBA
    /*const texto = await res.text();
    console.log('Respuesta cruda:', texto);
    const data = JSON.parse(texto);
    console.log('Usuarios parseados:', data);*/

    const data = await res.json();
    //console.log('Usuarios parseados:', data);
    const tbody = document.getElementById('tabla-usuarios');
    tbody.innerHTML = '';
    data.forEach(usuario => {
      const fila = `
        <tr>
          <td>${usuario.usuario_id}</td>
          <td>${usuario.usuario_nombre_completo}</td>
          <td>${usuario.usuario_codigo_especial}</td>
          <td>${usuario.usuario}</td>
          <td>${usuario.usuario_password_plana}</td>
          <td>${usuario.usuario_movil}</td>
          <td>${usuario.tipo_usuario}</td>
          <td>${usuario.rol}</td>
          <td>
            <button class="btn btn-sm btn-primary" onclick="editarUsuario(${usuario.usuario_id})">
              ✏️
            </button>
            <button class="btn btn-sm btn-danger" onclick="eliminarUsuario(${usuario.usuario_id})">
              🗑️
            </button>
          </td>
        </tr>
      `;
      tbody.insertAdjacentHTML('beforeend', fila);
    })
  } catch (error) {
    Swal.fire('Sesión expirada', 'Por favor inicia sesión nuevamente', 'warning');
    window.location.href = '/login'; //si quieres redirigir automáticamente
  }
}

// ✅ Registrar nuevo usuario o actualizar usuario ya registrado
async function guardarUsuario(e) {
  e.preventDefault();

  const form = e.target;
  const datos = Object.fromEntries(new FormData(form).entries());
  const esEdicion = form.getAttribute('data-modo') === 'editar';
  const url = esEdicion 
    ? '/actualizarUsuario'
    : '/crearUsuario'; 

  try {
    const res = await fetch(url, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
      body: JSON.stringify(datos)
    });

    const data = await res.json();
    if (data.exito || data.success) {
      Swal.fire(esEdicion ? '¡Usuario actualizado!' : '¡Usuario registrado!', '', 'success');
      form.reset();
      form.removeAttribute('data-modo');
      form.querySelector('button[type="submit"]').textContent = 'Registrar Usuario';
      cargarUsuarios();
    } else {
      Swal.fire('Error', data.error || 'No se pudo completar la operación.', 'error');
    }
  } catch (error) {
    Swal.fire('Error', 'Ocurrió un problema al guardar el usuario.', 'error');
    console.error(error);
  }
}

// 🗑️ Eliminar usuario por ID con confirmación
async function eliminarUsuario(id) {
  const confirmar = await Swal.fire({
    title: '¿Eliminar usuario?',
    text: 'Esta acción no se puede deshacer.',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Sí, eliminar',
    cancelButtonText: 'Cancelar'
  });

  if (!confirmar.isConfirmed) return;

  try {
    const res = await fetch('/eliminar.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ id })
    });

    const data = await res.json();

    if (data.exito) {
      Swal.fire('Eliminado', 'El usuario ha sido eliminado.', 'success');
      cargarUsuarios();
    } else {
      Swal.fire('Error', data.error || 'No se pudo eliminar el usuario.', 'error');
    }

  } catch (error) {
    Swal.fire('Error', 'Ocurrió un problema al eliminar el usuario.', 'error');
    console.error(error);
  }
}

// ✏️ Actualiza usuario por ID
async function editarUsuario(id) {
  try {
    const res = await fetch('/buscarUsuario', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ codigo: id })
    });
    const usuario = await res.json();

    if (usuario.error) {
      Swal.fire('Error', usuario.error, 'error');
      return;
    }

    const form = document.getElementById('form-crear-usuario');
    form.querySelector('[name="tipo_usuario"]').value = usuario.usuario_tipo_id;
    form.querySelector('[name="tipo_identificacion"]').value = usuario.usuario_tipo_identificacion;
    form.querySelector('[name="documento"]').value = usuario.usuario_documento;    
    form.querySelector('[name="nombre_completo"]').value = usuario.usuario_nombre_completo;
    form.querySelector('[name="direccion"]').value = usuario.usuario_direccion;
    form.querySelector('[name="usuario"]').value = usuario.usuario;
    form.querySelector('[name="fec_ingreso"]').value = usuario.usuario_fecha_ingreso;
    form.querySelector('[name="rol_empleado"]').value = usuario.usuario_rol_id;
    form.querySelector('[name="email"]').value = usuario.usuario_email;
    form.querySelector('[name="telefono"]').value = usuario.usuario_telefono;
    form.querySelector('[name="movil"]').value = usuario.usuario_movil;
    form.querySelector('[name="fec_nacimiento"]').value = usuario.usuario_fecha_nacimiento;
    form.querySelector('[name="usuario_estado"]').value = usuario.usuario_estado;
    form.querySelector('[name="usuario_id"]').value = usuario.usuario_id;
    form.querySelector('[name="password"]').value = usuario.usuario_password;
    form.querySelector('[name="codigo_especial"]').value = usuario.usuario_codigo_especial;
    form.querySelector('[name="sucursal"]').value = usuario.usuario_sucursal_id;
    form.setAttribute('data-modo', 'editar');
    form.querySelector('button[type="submit"]').textContent = 'Actualizar Usuario';
  } catch (error) {
    console.error('Error al cargar usuario:', error);
  }
}

// 📌 Inicializar eventos cuando cargue el DOM
document.addEventListener('DOMContentLoaded', () => {
  cargarUsuarios();

  const form = document.getElementById('form-crear-usuario');
  form.addEventListener('submit', guardarUsuario);
});
