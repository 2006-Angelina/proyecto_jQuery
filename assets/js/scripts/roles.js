$(document).ready(function() {
    // Cargar roles
    // function cargarRoles() {
    //     $.get("../api/roles.php?accion=leer", function(data) {
    //         $("#tablaRoles").html(data);
    //     });
    // }
    // cargarRoles();

    // Cargar roles
    let rolesTable = $('#tablaRoles').DataTable({
    
        ajax: {
            url: '../api/roles.php?accion=leer',
            dataSrc: ''
        },
        columns: [
            { data: 'acciones' },
            { data: 'id_rol' },
            { data: 'nombre_rol' },
            { data: 'descripcion' }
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

    // Crear rol
    $("#formAgregarRol").submit(function(e) {
        console.log('soy yo');
        e.preventDefault();
        $.post("../api/roles.php", $(this).serialize(), function(res) {
            console.log('esta es mi respuesta ' + res);
            res = res.trim();
            if(res === "existe"){
                alert('mireme')
                Swal.fire({
                    title: "Advertencia!",
                    text: "Ya existe un rol con ese nombre!",
                    icon: "warning"
                });
                console.log('yo de nuevo');
            }else if(res === "exito"){
                Swal.fire({
                    title: "Muy Bien!",
                    text: "Se ha creado el rol correctamente!",
                    icon: "success"
                });
                $("#modalAgregarRoles").modal("hide");
                rolesTable.ajax.reload(null, false);
            }
            
            console.log('¿hola?');
        });
    });

    // Editar rol (abrir modal con datos)
    $(document).on("click", ".btnEditarRol", function() {
        let id_rol = $(this).data("id_rol");
        let nombre_rol = $(this).data("nombre_rol");
        let descripcion = $(this).data("descripcion");

        $("#editIdRol").val(id_rol);
        $("#editNombreRol").val(nombre_rol);
        $("#editDescripcionRol").val(descripcion);

        $("#modalEditarRoles").modal("show");
    });

    // Actualizar rol
    $("#formEditarRol").submit(function(e) {
        e.preventDefault();
        $.post("../api/roles.php", $(this).serialize(), function(res) {
            res = res.trim();
            if (res === "exito") {
                Swal.fire({
                    title: "Muy Bien!",
                    text: "Se ha modificado el rol!",
                    icon: "success"
                });
                $("#modalEditarRoles").modal("hide");
                rolesTable.ajax.reload(null, false);
            }else if(res === "error"){
                Swal.fire({
                    title: "Error!",
                    text: "Hubo un error al modificar el rol!",
                    icon: "error"
                });
            }
            
        });
    });

    // Eliminar rol
    $(document).on("click", ".btnEliminarRol", function() {
        const swalWithBootstrapButtons = Swal.mixin({
            customClass: {
                confirmButton: "btn btn-success",
                cancelButton: "btn btn-danger"
            },
            buttonsStyling: false
        });

        swalWithBootstrapButtons.fire({
            title: "Desea Eliminar el Rol?",
            text: "No se puede luego recuperar!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Si, eliminar!",
            cancelButtonText: "No, Cancelar!",
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                let id_rol = $(this).data("id_rol");
                $.get("../api/roles.php?accion=eliminar&id_rol=" + id_rol, function() {
                    rolesTable.ajax.reload(null, false);
                });
            } else if (
                result.dismiss === Swal.DismissReason.cancel
            ) {
                swalWithBootstrapButtons.fire({
                    title: "Cancelado",
                    text: "No se ha eliminado el rol.",
                    icon: "error"
                });
            }
        });
    });
});



