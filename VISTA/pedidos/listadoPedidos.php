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
                    <h1 class="m-0"> Mis pedidos</h1>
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
            <div class="card">
                    
              <div class="card-body">
                <table class="table table-bordered">
                  <thead>
                    <tr>
                      <th style="width: 10px;">#</th>
                      <th>Fecha</th>
                      <th>Domicilio</th>
                      <th>Productos</th>
                      <th>Estado</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td style="width: 10px">1.</td>
                      <td>07/08/2021</td>
                      <td>Italia 2125 - José Hernandez - San Fco</td>
                      <td>
                        <ul>
                          <li>1 Bidón 10 litros</li>
                        </ul>
                      </td>
                      <td><span class="badge badge-warning">Pendiente</span</td>
                    </tr>
                    <tr>
                        <td style="width: 10px">2.</td>
                      <td>27/07/2021</td>
                      <td>Italia 2125 - José Hernandez - San Fco</td>
                      <td>
                        <ul>
                          <li>2 Bidón 20 litros</li>
                          <li>4 Cajas café</li>
                        </ul>
                      </td>
                      <td><span class="badge badge-success">Entregado</span></td>
                    </tr>
                  </tbody>
                </table>
              </div>


              <div class="card-footer clearfix">
                <ul class="pagination pagination-sm m-0 float-right">
                  <li class="page-item"><a class="page-link" href="#">&laquo;</a></li>
                  <li class="page-item"><a class="page-link" href="#">1</a></li>
                  <li class="page-item"><a class="page-link" href="#">2</a></li>
                  <li class="page-item"><a class="page-link" href="#">3</a></li>
                  <li class="page-item"><a class="page-link" href="#">&raquo;</a></li>
                </ul>
              </div>

            </div>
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