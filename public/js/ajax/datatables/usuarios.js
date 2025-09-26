document.addEventListener('DOMContentLoaded', () => {
  const tabla = $('#tablaUsuarios').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      url: '../../../app/ajax/usuarios/datatables.php',
      type: 'POST',
      data: function (d) {
        d.searchTerm = document.getElementById('filtroUsuarios').value;
      }
    },
    searching: false, // búsqueda personalizada externa
    ordering: true,
    lengthMenu: [5, 10, 25, 50],
    pageLength: 10,
    columns: [
      { data: 'usuario_nombre_completo' },
      { data: 'usuario_telefono' },
      { data: 'usuario_movil' },
      { data: 'tipo_usuario' },
      { data: 'rol' },
      {
        data: 'usuario_id',
        render: function (id) {
          return `
            <button class="btn btn-sm btn-primary" onclick="editarUsuario(${id})">✏️</button>
            <button class="btn btn-sm btn-danger" onclick="eliminarUsuario(${id})">🗑️</button>
          `;
        },
        orderable: false
      }
    ],
    language: {
      url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json'
    }
  });

  // Evento de búsqueda personalizada
  document.getElementById('filtroUsuarios').addEventListener('keyup', () => {
    tabla.ajax.reload();
  });
});
