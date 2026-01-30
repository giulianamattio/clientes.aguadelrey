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
    <style>
    .table td, .table th {
        border-top: none;
    }
    .table thead th {
        border-bottom: none;
    }

  </style>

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
                    <h1 class="m-0"> Nuevo Pedido</h1>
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
                        <label for="fecha">Fecha</label>
                        <input type="text" id="fecha" name="fecha" class="form-control form-control-sm" disabled placeholder="11/08/2021" value="11/08/2021">  
                      </div>
                    </div>
                    
                    <div class="col-sm-4">
                      <div class="form-group">
                        <label for="fecha">Domicilio</label><br>
                        <input type="radio" name="radio1" checked>
                        Italia 2125 - José Hernandez - San Francisco
                      </div>
                    </div>
                </div>

                <label for="productos">Productos</label>
 
                <div class="col-md-8 card-body p-0">
                    <table id="lista_productos" class="table table-sm" style="border: none;"> 
                    <thead>
                        <tr>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>  </th> 
                        </tr> 
                    </thead> 
                    <tbody> 
                        <tr>
                            <td>
                                <select class="form-control form-control-sm" id="productos">
                                    <option value="bidon20" selected>Bidón 20 litros</option>
                                    <option value="bidon10">Bidón 10 litros</option>
                                </select> 
                            </td> 
                            <td> 
                                <input type="number" class="form-control form-control-sm" name="cantidad" class="cantidad" />  
                            </td> 
                            <td>  
                                <i class="fas fa-minus-square fa-lg button_eliminar_producto" style="color: #dc3545;"></i>
                            </td> 
                        </tr> 
                    </tbody> 
                    <tfoot> 
                        <tr> 
                        <td colspan="3"> 
                            <div class="row align-items-center h-100 justify-content-center" style="margin-top: 5px;">
                                <i class="nav-icon fas fa-plus-square fa-lg button_agregar_producto" style="color: #28a745;"></i>
                            </div>
                        </td> 
                    </tr> 
                    </tfoot> 
                </table> 
                </div>



                <div class="card-header"></div> <br/>

                <div class="row align-items-center h-100 justify-content-center">
                    <div class="col-auto">
                        <button type="submit" class="btn btn-success ">Crear Pedido</button>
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
<script src="/VISTA/script/productos.js"></script>
</body>
</html>