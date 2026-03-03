<!DOCTYPE html>
<html>

<head>
  <meta charset="uft-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Clinica</title>
  <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
</head>

<body>
  <nav class="navbar navbar-expand-lg bg-danger" data-bs-theme="dark">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">Clinica Brasil</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="index.php">Home</a>
          </li>

          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Medicos(as)
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="?page=cadastrar-medico">Cadastrar</a></li>
              <li><a class="dropdown-item" href="?page=listar-medico">Listar</a></li>
            </ul>
          </li>

          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Pacientes
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="?page=cadastrar-paciente">Cadastrar</a></li>
              <li><a class="dropdown-item" href="?page=listar-paciente">Listar</a></li>
            </ul>
          </li>

          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Consultas
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="?page=cadastrar-reservas">Cadastrar</a></li>
              <li><a class="dropdown-item" href="?page=listar-reservas">Listar</a></li>
            </ul>
          </li>    
        </ul>
        <form class="d-flex" role="search">
          <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" />
          <button class="btn btn-outline-success" type="submit">Pesquisar</button>
        </form>
      </div>
    </div>
  </nav>

  <div class="container mt-3">
    <div class="row">
      <div class="col">
        <?php
        //arquivo de conexão
        include('config.php');
        switch (@$_REQUEST["page"]) {

          //medico 
          case 'cadastrar-medico';
            include('cadastrar-medico.php');
            break;
          case 'listar-medico';
            include('listar-medico.php');
            break;
          case 'editar-medico';
            include('editar-medico.php');
            break;
          case 'salvar-medico';
            include('salvar-medico.php');
            break;

          //paciente 
          case 'cadastrar-paciente':
            include('cadastrar-paciente.php');
            break;
          case 'listar-paciente':
            include('listar-paciente.php');
            break;
          case 'editar-paciente':
            include('editar-paciente.php');
            break;
          case 'salvar-paciente':
            include('salvar-paciente.php');
            break;


          //reservas 
          case 'cadastrar-reservas':
            include('cadastrar-reservas.php');
            break;
          case 'listar-reservas':
            include('listar-reservas.php');
            break;
          case 'editar-reservas':
            include('editar-reservas.php');
            break;
          case 'salvar-reservas':
            include('salvar-reservas.php');
            break;

          
          default:
            print "<h1> Bem vindo ao site da Clinica Brasil!!</h1>";
        }

        ?>
      </div>
    </div>
  </div>

  <script src="js/bootstrap.bundle.js"></script>
</body>

</html>
