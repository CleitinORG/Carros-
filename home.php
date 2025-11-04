<?php
require_once "AutomoveisDAO.php";
$dao = new AutomoveisDAO();

$imagens = $dao->listarImgs();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Home</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body data-bs-theme="dark" class="bg-dark text-white">


<nav class="navbar navbar-expand-lg bg-dark border-bottom border-danger">
  <div class="container-fluid">
    <a class="navbar-brand text-danger fw-bold" href="home.php">Carros+</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link active text-white" href="home.php">Home</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="TelaCadastro.php">Cadastrar</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="TelaConsulta.php">Consultar</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="TelaAltera.php">Alterar/Excluir</a></li>
      </ul>
      <a href="index.php" class="btn btn-danger">Sair</a>
    </div>
  </div>
</nav>


<div id="carroselCarros" class="carousel slide mt-3">
  <div class="carousel-indicators">
    <?php for($i=0; $i<count($imagens); $i++): ?>
      <button type="button" data-bs-target="#carroselCarros" data-bs-slide-to="<?= $i ?>" class="<?= $i==0 ? 'active' : '' ?>"></button>
    <?php endfor; ?>
  </div>

  <div class="carousel-inner">
    <?php if(count($imagens) > 0): ?>
      <?php foreach($imagens as $index => $img): ?>
        <div class="carousel-item <?= $index==0 ? 'active' : '' ?>">
          <img src="img/<?= $img ?>" class="d-block w-100" style="max-height:450px; object-fit:cover;">
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <div class="carousel-item active text-center p-5">
        <h4 class="text-danger">Nenhuma imagem cadastrada ainda</h4>
      </div>
    <?php endif; ?>
  </div>

  <button class="carousel-control-prev" type="button" data-bs-target="#carroselCarros" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carroselCarros" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
