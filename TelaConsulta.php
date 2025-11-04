<?php
require_once "Automoveis.php";
require_once "AutomoveisDAO.php";

$dao = new AutomoveisDAO();
$carros = $dao->listar();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Consulta de Carros</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body data-bs-theme="dark" class="bg-dark text-white">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg bg-dark border-bottom border-danger">
  <div class="container-fluid">
    <a class="navbar-brand text-danger fw-bold" href="home.php">Carros+</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link text-white" href="home.php">Home</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="TelaCadastro.php">Cadastrar</a></li>
        <li class="nav-item"><a class="nav-link active text-white" href="TelaConsulta.php">Consultar</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="TelaAltera.php">Alterar/Excluir</a></li>
      </ul>
      <a href="index.php" class="btn btn-danger">Sair</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
    <h2 class="text-danger mb-4">Consulta de Carros</h2>
    <?php if(count($carros) === 0): ?>
        <div class="alert alert-danger">Nenhum carro cadastrado.</div>
    <?php else: ?>
        <table class="table table-dark table-striped table-bordered">
            <thead>
                <tr class="text-danger">
                    <th>Modelo</th>
                    <th>Marca</th>
                    <th>Placa</th>
                    <th>Chassi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($carros as $c): ?>
                    <tr>
                        <td><?= $c->getModelo() ?></td>
                        <td><?= $c->getMarca() ?></td>
                        <td><?= $c->getPlaca() ?></td>
                        <td><?= $c->getChassi() ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
