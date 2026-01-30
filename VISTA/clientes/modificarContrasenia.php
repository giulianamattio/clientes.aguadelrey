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


    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container">
                <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0"> Modificar Contraseña</h1>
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
        
        <div class="col-md-12">
            <div class="card card-primary">
              <form>
                <div class="card-body">
                    
                <div class="row">
                    <div class="col-sm-4">
                      <div class="form-group">
                        <label for="fecha">Contraseña anterior</label>
                        <input type="text" id="fecha" name="fecha" class="form-control form-control-sm" >  
                      </div>
                    </div>

                    <div class="col-sm-4">
                      <div class="form-group">
                        <label for="fecha">Nueva contraseña</label>
                        <input type="text" id="fecha" name="fecha" class="form-control form-control-sm">  
                      </div>
                    </div>

                    
                    <div class="col-sm-4">
                      <div class="form-group">
                        <label for="fecha">Repita la nueva contraseña</label>
                        <input type="text" id="fecha" name="fecha" class="form-control form-control-sm">  
                      </div>
                    </div>
                  </div>

                <div class="card-header"></div> <br/>

                <div class="row align-items-center h-100 justify-content-center">
                    <div class="col-auto">
                        <button type="button" class="btn btn-default" onclick="javascript:volverHome()">Cancelar</button>
                        <button type="submit" class="btn btn-success ">Guardar</button>
                    </div>
                </div>

              </form>
            </div>
          </div>

        </div>
      </div>
    </div>


  </div>



<?php
require($_SERVER["DOCUMENT_ROOT"].'/VISTA/script/scriptGeneral.php');
?>
</body>
</html>
