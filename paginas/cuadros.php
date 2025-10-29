<?php 
    session_start();
    include_once 'estructura/cabecera.php';
?>
<script type="text/javascript" src="../assets/js/scripts/cuadros.js"></script>
  <body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
    <!--begin::App Wrapper-->
    <div class="app-wrapper">
      <!--begin::Header-->
<?php 
    include_once 'estructura/menu.php';
?>
      <!--end::Header-->
      <!--begin::Sidebar-->

      <!--end::Sidebar-->
      <!--begin::App Main-->
      <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6"><h3 class="mb-0">Gestión de Cuadros</h3></div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                  <li class="breadcrumb-item"><a href="inicio.php">Inicio</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Gestión de  Cuadros</li>
                </ol>
              </div>
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                  <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#modalAgregarCuadros">Agregar  Cuadro</button>
              </div>
            </div>
            <div class="row">
                <table id="tablaCuadros" class="table table-bordered">
                    <thead class="table">
                    <tr>
                        <th>Acciones</th>
                        <th>ID</th>
                        <th>Id_usuarion</th>
                        <th>Id_estado_cuadro</th>
                        <th>Titulo</th>
                        <th>Año</th>
                        <th>Tecnica</th>
                        <th>Dimensiones</th>
                        <th>Descripcion</th>
                        <th>Precio</th>
                    </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content-->
      </main>
      <!--end::App Main-->
      <!--begin::Footer-->
      <footer class="app-footer">
        <!--begin::To the end-->
        <div class="float-end d-none d-sm-inline">Software Art Gallery</div>
        <!--end::To the end-->
        <!--begin::Copyright-->
        <strong>
          Copyright &copy; 2025&nbsp;
          Angelina Ocampo
        </strong>
        Todos los derechos reservados.
        <!--end::Copyright-->
      </footer>
      <!--end::Footer-->
    </div>
    <!--end::App Wrapper-->
    <!--begin::Script-->
    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <?php 
    include_once '../modals/cuadros.php';
    include_once 'estructura/pie.php';
    ?>
  </body>
  <!--end::Body-->
</html>