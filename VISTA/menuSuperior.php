<!-- Navbar -->
<nav class="main-header navbar navbar-expand-md navbar-light navbar-white">
    <div class="container">
      <a href="/principal" class="navbar-brand">
        <img src="/VISTA/imagenes/logoAgua.jpg" alt="Agua del rey" class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light"><b>Sistema de Clientes </b></span>
      </a>

      <button class="navbar-toggler order-1" type="button" data-toggle="collapse" data-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse order-3" id="navbarCollapse">

        <!-- SEARCH FORM -->
        <form class="form-inline ml-0 ml-md-3">
          <div class="input-group input-group-sm">
            <input class="form-control form-control-navbar" type="search" placeholder="Buscar" aria-label="Search">
            <div class="input-group-append">
              <button class="btn btn-navbar" type="submit">
                <i class="fas fa-search"></i>
              </button>
            </div>
          </div>
        </form>
      </div>

      <!-- Right navbar links -->
      <ul class="order-1 order-md-3 navbar-nav navbar-no-expand ml-auto">
        <?php
        $logueado = true;

        if($logueado == true){
          ?>
          <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#">
              <i class="far fa-user"></i>&nbsp; Pedro González
            </a>
            <div class="float-right dropdown-menu dropdown-menu-lg dropdown-menu-right" style="max-width: 80px;">
              <a href="/modificarPerfil" class=" dropdown-item">
                <i class="fas fa-user-edit mr-2"></i> Modificar perfil
              </a>
              <div class="dropdown-divider"></div>
              <a href="/modificarContrasenia" class="dropdown-item">
                <i class="fas fa-key mr-2"></i> Modificar Contraseña
              </a>
              <div class="dropdown-divider"></div>
              <a href="/misPedidos" class="dropdown-item">
                <i class="far fa-list-alt mr-2"></i> Mis pedidos
              </a>
              <div class="dropdown-divider"></div>
              <a href="/estadistica" class="dropdown-item">
                <i class="fas fa-chart-line mr-2"></i> Estadísticas
              </a>
              <div class="dropdown-divider"></div>
              <a href="/logout" class="dropdown-item">
                <i class="fas fa-sign-out-alt mr-2"></i> Cerrar Sesión
              </a>
            </div>
          </li>
          <?php
        }else if($logueado == false){
          ?>
           <li class="nav-item dropdown">
            <a class="nav-link" href="/index">
              Iniciar Sesión
            </a>
            <a class="nav-link" href="/">
              Crear Cuenta
            </a>
          </li>
          <?php
        }
        ?>
      </ul>
    </div>
  </nav>
  <!-- /.navbar -->