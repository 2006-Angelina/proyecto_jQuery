$(document).ready(function() {
    // Cargar usuarios
    // function cargarUsuarios() {
    //     $.get("../api/usuarios.php?accion=leer", function(data) {
    //         $("#tablaUsuarios").html(data);
    //     });
    // }
    // cargarUsuarios();

    // Cargar usuarios
    let usuariosTable = $('#tablaUsuarios').DataTable({
    
        ajax: {
            url: '../api/usuarios.php?accion=leer',
            dataSrc: ''
        },
        columns: [
            { data: 'acciones' },
            { data: 'id_usuario' },
            { data: 'id_rol' },
            { data: 'nombre_usuario' },
            { data: 'email' },
            { data: 'telefono' },
            { data: 'fecha_creacion' },
            { data: 'ultima_conexion' }
        ],
        layout: {
            topStart: {
                buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
            }
        },
        columnDefs: [{ orderable: false, targets: 0 }],
        language: { url: 'https://cdn.datatables.net/plug-ins/2.0.3/i18n/es-ES.json' },
        pageLength: 5, 
        paging:true, 
        paginType:"numbers"

    });

    // Crear usuario
    $("#formAgregarUsuario").submit(function(e) {
        let contra      = $("[name='contrasena']").val();
        let confirm     = $("[name='confirmacion']").val();

        if (contra !== confirm) {
            Swal.fire({
                title: "Advertencia!",
                text: "La contraseña y su confirmación no coinciden",
                icon: "warning"
            });
            return false;
        }

        e.preventDefault();
        $.post("../api/usuarios.php", $(this).serialize(), function(res) {
            console.log(res);
            if(res ==="existe"){
                Swal.fire({
                    title: "Advertencia!",
                    text: "Ya se encuentra un usuario con ese correo!",
                    icon: "warning"
                });
            }else if(res ==="exito"){
                Swal.fire({
                    title: "Muy Bien!",
                    text: "Se ha creado el registro!",
                    icon: "success"
                });
                $("#modalAgregarUsuarios").modal("hide");
                usuariosTable.ajax.reload(null, false);
            }
            
        });
    });

    // Editar usuario (abrir modal con datos)
    $(document).on("click", ".btnEditar", function() {
        let id_usuario = $(this).data("id_usuario");
        let nombre_usuario = $(this).data("nombre_usuario");
        let email = $(this).data("email");
        let telefono = $(this).data("telefono");

        $("#editId").val(id_usuario);
        $("#editNombre_usuario").val(nombre_usuario);
        $("#editEmail").val(email);
        $("#editTelefono").val(telefono);

        $("#modalEditarUsuarios").modal("show");
    });

    // Actualizar usuario
    $("#formEditarUsuario").submit(function(e) {
        e.preventDefault();
        $.post("../api/usuarios.php", $(this).serialize(), function(res) {
            if (res === "exito") {
                Swal.fire({
                    title: "Muy Bien!",
                    text: "Se ha modificado el registro!",
                    icon: "success"
                });
                $("#modalEditarUsuarios").modal("hide");
                usuariosTable.ajax.reload(null, false);
            }else if(res === "error"){
                Swal.fire({
                    title: "Error!",
                    text: "hay un error al modificar!",
                    icon: "error"
                });
            }
            
        });
    });

    // Eliminar usuario
    $(document).on("click", ".btnEliminar", function() {
        const swalWithBootstrapButtons = Swal.mixin({
            customClass: {
                confirmButton: "btn btn-success",
                cancelButton: "btn btn-danger"
            },
            buttonsStyling: false
            });
            swalWithBootstrapButtons.fire({
            title: "Desea Eliminar el Registro?",
            text: "No se puede luego recuperar!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Si, Deseo Eliminar!",
            cancelButtonText: "No, Cancelar!",
            reverseButtons: true
            }).then((result) => {
            if (result.isConfirmed) {
                let id_usuario = $(this).data("id_usuario");
                $.get("../api/usuarios.php?accion=eliminar&id_usuario=" + id_usuario, function() {
                    usuariosTable.ajax.reload(null, false);
                });
                // swalWithBootstrapButtons.fire({
                // title: "Deleted!",
                // text: "Your file has been deleted.",
                // icon: "success"
                // });
            } else if (
                /* Read more about handling dismissals below */
                result.dismiss === Swal.DismissReason.cancel
            ) {
                swalWithBootstrapButtons.fire({
                title: "Cancelled",
                text: "Your imaginary file is safe :)",
                icon: "error"
                });
            }
            });


        // if (confirm("¿Seguro que deseas eliminar este usuario?")) {
        //     let id = $(this).data("id");
        //     $.get("api/eliminar.php?id=" + id, function() {
        //         cargarUsuarios();
        //     });
        // }
    });
});
