<!DOCTYPE html>
<!--
This is a starter template page. Use this page to start your new project from
scratch. This page gets rid of all links and provides the needed markup only.
-->
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Agua del Rey | Clientes</title>

  <?php 
  require($_SERVER["DOCUMENT_ROOT"].'/configuraciones/inicializacion.php');
  require($_SERVER["DOCUMENT_ROOT"].'/VISTA/css/cssGeneral.php');
  ?>
</head>
<body class="hold-transition layout-top-nav">
<div class="wrapper">

    <?php 
    require($_SERVER["DOCUMENT_ROOT"].'/VISTA/menuSuperior.php');
    ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container">
        <div class="row mb-2">
          <div class="col-sm-6">
            <!--<h1 class="m-0"> PRODUCTOS</h1>-->
          </div>
          <div class="col-sm-6">
          </div>
        </div>
      </div>
    </div>



    <!-- Main content -->
    <div class="content">
      <div class="container">
        <div class="row">
        <?php
          require($_SERVER["DOCUMENT_ROOT"].'/VISTA/modulosHome.php');
        ?>
        </div>
      </div>
    </div>


  </div>

  <aside class="control-sidebar control-sidebar-dark"></aside>


  <footer class="main-footer">
    <div class="float-right d-none d-sm-inline">
      <b>Version </b> 1.0.0
    </div>
    <strong>Copyright &copy; <a href="">Agua del Rey</a>.</strong> Todos los derechos reservados.
  </footer>
</div>


<?php
require($_SERVER["DOCUMENT_ROOT"].'/VISTA/script/scriptGeneral.php');
?>
</body>
</html>






