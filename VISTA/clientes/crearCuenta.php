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

</head>
<body class="hold-transition register-page">
<div class="register-box">
  <div class="register-logo">
    <a href="/index">AGUA DEL REY</a>
  </div>

  <div class="card">
    <div class="card-body register-card-body">
      <p class="login-box-msg">¡Ya falta poco! Termine de completar su información</p>

      <form action="/resultado/exito/si" method="post">
        <div class="input-group mb-3">
          <input type="text" class="form-control" placeholder="Nombre o Razón social" value="LAS ROSAS S.R.L">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="text" class="form-control" placeholder="DNI" disabled>
          <div class="input-group-append">
            <div class="input-group-text">
                <i class="far fa-id-card"></i>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="text" class="form-control" placeholder="CUIT/CUIL" disabled value="30-25898785-1">
          <div class="input-group-append">
            <div class="input-group-text">
                <i class="far fa-id-card"></i>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="text" class="form-control" placeholder="Teléfono" value="03564-15885566">
          <div class="input-group-append">
            <div class="input-group-text">
                <i class="fas fa-phone-alt"></i>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="email" class="form-control" placeholder="Email" value="administarcion@lasrosas.com.ar">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-envelope"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="password" class="form-control" placeholder="Contraseña">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="password" class="form-control" placeholder="Repita la contraseña">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-12">
            <div class="icheck-primary">
              <input type="checkbox" id="agreeTerms" name="terms" value="agree">
              <label for="agreeTerms">
               Acepto los <a href="#">términos y condiciones</a>
              </label>
            </div>
          </div>
          </br>
          <div class="col-12">
            <button type="submit" class="btn btn-primary btn-block">Crear cuenta</button>
          </div>
        </div>
      </form>

      </br>
      <a href="/index" class="text-center">Ya estoy registrado. Iniciar sesion</a></br>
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
