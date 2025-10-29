$(document).ready(function() {
    // Cargar cuadros
    // function cargarCuadros() {
    //     $.get("../api/cuadros.php?accion=leer", function(data) {
    //         $("#tablaCuadros").html(data);
    //     });
    // }
    // cargarCuadros();

    let cuadrosTable = $('#tablaCuadros').DataTable({
    
        ajax: {
            url: '../api/cuadros.php?accion=leer',
            dataSrc: ''
        },
        columns: [
            { data: 'acciones' },
            { data: 'id_cuadro' },
            { data: 'id_pintor' },
            { data: 'id_estado' },
            { data: 'titulo' },
            { data: 'anio' },
            { data: 'tecnica' },
            { data: 'dimensiones' },
            { data: 'descripcion' },
            { data: 'precio' }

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
    // Crear cuadro
    $("#formAgregarCuadro").submit(function(e) {
        e.preventDefault();
        $.post("../api/cuadros.php", $(this).serialize(), function(res) {
            res = res.trim();
    
            if(res === "exito"){
                Swal.fire({
                    title: "Muy Bien!",
                    text: "Se ha agregado el cuadro correctamente!",
                    icon: "success"
                });
                $("#modalAgregarCuadros").modal("hide");
                cuadrosTable.ajax.reload(null, false);

            }else if(res ==='no_valido_titulo'){
                Swal.fire({
                    title: "Cuidado!",
                    text: "El nombre de esta obra ya se encuentra registrada con este mismo usuario!",
                    icon: "error"
                });
                $("#modalAgregarCuadros").modal("hide");
                cuadrosTable.ajax.reload(null, false);
            }
        });
    });

    // Editar cuadro (abrir modal con datos)
    $(document).on("click", ".btnEditarCuadro", function() {
        let id_cuadro = $(this).data("id_cuadro");
        let titulo = $(this).data("titulo");
        let anio = $(this).data("anio");
        let tecnica = $(this).data("tecnica");
        let dimensiones = $(this).data("dimensiones");
        let descripcion = $(this).data("descripcion");
        let precio = $(this).data("precio");

        $("#editIdCuadro").val(id_cuadro);
        $("#editTitulo").val(titulo);
        $("#editAnio").val(anio);
        $("#editTecnica").val(tecnica);
        $("#editDimensiones").val(dimensiones);
        $("#editDescripcion").val(descripcion);
        $("#editPrecio").val(precio);

        $("#modalEditarCuadros").modal("show");
    });

    // Actualizar cuadro
    $("#formEditarCuadro").submit(function(e) {
        e.preventDefault();
        $.post("../api/cuadros.php", $(this).serialize(), function(res) {
            if (res === "exito") {
                Swal.fire({
                    title: "Muy Bien!",
                    text: "Se ha modificado el cuadro!",
                    icon: "success"
                });
                $("#modalEditarCuadros").modal("hide");
                cuadrosTable.ajax.reload(null, false);
            }else if(res === "error"){
                Swal.fire({
                    title: "Error!",
                    text: "Hubo un problema al modificar el cuadro!",
                    icon: "error"
                });
            }
        });
    });

    // Eliminar cuadro
    $(document).on("click", ".btnEliminarCuadro", function() {
        const swalWithBootstrapButtons = Swal.mixin({
            customClass: {
                confirmButton: "btn btn-success",
                cancelButton: "btn btn-danger"
            },
            buttonsStyling: false
        });
        swalWithBootstrapButtons.fire({
            title: "Desea eliminar este cuadro?",
            text: "No se podrá recuperar luego!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Sí, eliminar!",
            cancelButtonText: "No, cancelar!",
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                let id_cuadro = $(this).data("id_cuadro");
                $.get("../api/cuadros.php?accion=eliminar&id_cuadro=" + id_cuadro, function() {
                    cuadrosTable.ajax.reload(null, false);
                });
            }
        });
    });
});