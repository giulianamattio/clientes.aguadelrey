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
                    <h1 class="m-0"> Modificar Perfil</h1>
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
                        <label for="fecha">Nombre y Apellido / Razón Social</label>
                        <input type="text" id="fecha" name="fecha" class="form-control form-control-sm" value="Pedro Gonzalez">  
                      </div>
                    </div>

                    <div class="col-sm-4">
                      <div class="form-group">
                        <label for="fecha">DNI</label>
                        <input type="text" id="fecha" name="fecha" class="form-control form-control-sm" disabled value="35698888">  
                      </div>
                    </div>

                    
                    <div class="col-sm-4">
                      <div class="form-group">
                        <label for="fecha">CUIT / CUIL</label>
                        <input type="text" id="fecha" name="fecha" class="form-control form-control-sm" disabled value="">  
                      </div>
                    </div>

                    <div class="col-sm-4">
                      <div class="form-group">
                        <label for="fecha">Correo electrónico</label>
                        <input type="text" id="fecha" name="fecha" class="form-control form-control-sm" value="pedroG@gmail.com">  
                      </div>
                    </div>

                    <div class="col-sm-4">
                      <div class="form-group">
                        <label for="fecha">Teléfono</label>
                        <input type="text" id="fecha" name="fecha" class="form-control form-control-sm" value="03564 15623358">  
                      </div>
                    </div>

                    
                    <div class="col-md-8 card-body p-0">
                        &nbsp;&nbsp;&nbsp;<label for="fecha">Domicilios</label>
                    <table id="lista_productos" class="table table-sm" style="border: none;"> 
                    <thead>
                        <tr>
                        <th>Calle</th>
                        <th style="width: 70px;">Nro</th>
                        <th style="width: 50px;">Piso</th>
                        <th style="width: 50px;">Dpto.</th>
                        <th>Barrio</th>
                        <th>Ciudad</th>  
                        </tr> 
                    </thead> 
                    <tbody> 
                        <tr>
                          <td>
                            <input type="text" class="form-control form-control-sm" name="cantidad" class="cantidad" value="Italia"/>  
                          </td>
                          <td  style="width: 70px;">
                            <input type="text" class="form-control form-control-sm" name="cantidad" class="cantidad" value="2125"/>  
                          </td>
                          <td  style="width: 50px;">
                            <input type="text" class="form-control form-control-sm" name="piso" class="piso" value=""/>  
                          </td>
                          <td style="width: 50px;">
                            <input type="text" class="form-control form-control-sm" name="dpto" class="dpto" value=""/>  
                          </td>
                            <td> 
                                <input type="text" class="form-control form-control-sm" name="cantidad" class="cantidad" value= "José Hernandez 256"/>  
                            </td> 
                            <td>
                                <select class="form-control form-control-sm" id="ciudades">
                                    <option value="sanFco" selected>San Francisco</option>
                                    <option value="morteros">Morteros</option>
                                </select> 
                            </td> 
                            <td>  
                                <i class="fas fa-minus-square fa-lg button_eliminar_producto" style="color: #dc3545;"></i>
                            </td> 
                        </tr> 
                    </tbody> 
                    <tfoot> 
                        <tr> 
                        <td colspan="6"> 
                            <div class="row align-items-center h-100 justify-content-center" style="margin-top: 5px;">
                                <i class="nav-icon fas fa-plus-square fa-lg button_agregar_producto" style="color: #28a745;"></i>
                            </div>
                        </td> 
                    </tr> 
                    </tfoot> 
                </table> 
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
<script src="/VISTA/script/productos.js"></script>
</body>
</html>