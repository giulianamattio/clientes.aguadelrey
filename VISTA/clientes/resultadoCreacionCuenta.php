<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Agua del rey | Crear cuenta</title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="/plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <link rel="stylesheet" href="/dist/css/adminlte.min.css">

  <?php
  $resultado = $_GET["resultado"];
  $cliente = $_GET["cliente"];
  ?>
  
  <style>
    .alert-success {
      color: #155724;
      background-color: #d4edda;
      border-color: #c3e6cb;
    }
    .alert-danger {
      color: #721c24;
      background-color: #f8d7da;
      border-color: #f5c6cb;
    }
  </style>


</head>
<body class="hold-transition register-page">
<div class="register-box">
  <div class="register-logo">
    <a href="/index">AGUA DEL REY</a>
  </div>

  <div class="card">
    <div class="card-body register-card-body">
      <!--<p class="login-box-msg">¡Ya falta poco! Termine de completar su información</p>-->

        <div class="input-group mb-3">
            <?php
            if($resultado == "exito"){
                if($cliente == "si"){
                    ?>
                    <div class="alert alert-success alert-dismissable">
                        <strong>Perfecto!</strong> Se registró correctamente. Revise su casilla de correo para validar la cuenta.
                    </div>
                    <?php
                }else if($cliente == "no"){
                    ?>
                    <div class="alert alert-success alert-dismissable">
                        <strong>Perfecto!</strong> Se registró correctamente, pronto nos pondremos en contacto para validar el inicio de sesión.
                    </div>
                    <?php
                }
            }else if($resultado == "error"){
                ?>
                
                <div id="mensajeErrorSincronizacion" class="alert alert-danger alert-dismissable">
                    <strong>Atenci&oacute;n!</strong> Ocurri&oacute; un error al crear la cuenta. Int&eacute;ntelo nuevamente mas tarde.
                </div>
                <?php
            }
            ?>
        </div>

      <div style="text-align: center;">
        <a href="/index" class="text-center">Iniciar sesion</a></br>
      </div>
    </div>
    <!-- /.form-box -->
  </div><!-- /.card -->
</div>
<!-- /.register-box -->

<script src="/plugins/jquery/jquery.min.js"></script>
<script src="/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="/dist/js/adminlte.min.js"></script>

</body>
</html>
