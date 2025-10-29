$(document).ready(function() {
    // Cargar estados de cuadros
    // function cargarEstadosCuadros() {
    //     $.get("../api/estados_cuadros.php?accion=leer", function(data) {
    //         $("#tablaEstadoCuadros").html(data);
    //     });
    // }
    // cargarEstadosCuadros();
    let estadosCuadrosTable = $('#tablaEstadoCuadros').DataTable({
    
        ajax: {
            url: '../api/estados_cuadros.php?accion=leer',
            dataSrc: ''
        },
        columns: [
            { data: 'acciones' },
            { data: 'id_estado_cuadros' },
            { data: 'nombre' },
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

    // Crear estado
    $("#formAgregarEstadoCuadro").submit(function(e) {
        e.preventDefault();
        $.post("../api/estados_cuadros.php", $(this).serialize(), function(res) {
            if(res === "existe"){
                Swal.fire({
                    title: "Advertencia!",
                    text: "Ya existe un estado con ese nombre!",
                    icon: "warning"
                });
            }else if(res === "exito"){
                Swal.fire({
                    title: "Muy Bien!",
                    text: "Se ha creado el estado correctamente!",
                    icon: "success"
                });
                $("#modalAgregarEstadoCuadros").modal("hide");
                estadosCuadrosTable.ajax.reload(null, false);
            }
        });
    });

    // Editar estado (abrir modal con datos)
    $(document).on("click", ".btnEditarEstadoCuadro", function() {
        let id_estado_cuadros = $(this).data("id_estado_cuadros");
        let nombre = $(this).data("nombre");
        let descripcion = $(this).data("descripcion");

        $("#editIdEstadoCuadro").val(id_estado_cuadros);
        $("#editNombre").val(nombre);
        $("#editDescripcion").val(descripcion);

        $("#modalEditarEstadoCuadros").modal("show");
    });

    // Actualizar estado
    $("#formEditarEstadoCuadro").submit(function(e) {
        e.preventDefault();
        $.post("../api/estados_cuadros.php", $(this).serialize(), function(res) {
            if (res === "exito") {
                Swal.fire({
                    title: "Muy Bien!",
                    text: "Se ha modificado el estado!",
                    icon: "success"
                });
                $("#modalEditarEstadoCuadros").modal("hide");
                estadosCuadrosTable.ajax.reload(null, false);
            }else if(res === "error"){
                Swal.fire({
                    title: "Error!",
                    text: "Hubo un error al modificar!",
                    icon: "error"
                });
            }
        });
    });

    // Eliminar estado
    $(document).on("click", ".btnEliminarEstadoCuadro", function() {
        const swalWithBootstrapButtons = Swal.mixin({
            customClass: {
                confirmButton: "btn btn-success",
                cancelButton: "btn btn-danger"
            },
            buttonsStyling: false
        });
        swalWithBootstrapButtons.fire({
            title: "Desea eliminar este estado?",
            text: "No se podrá recuperar después!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Sí, eliminar!",
            cancelButtonText: "No, cancelar!",
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                let id_estado_cuadros = $(this).data("id_estado_cuadros");
                $.get("../api/estados_cuadros.php?accion=eliminar&id_estado_cuadros=" + id_estado_cuadros, function() {
                    estadosCuadrosTable.ajax.reload(null, false);
                });
            }
        });
    });
});