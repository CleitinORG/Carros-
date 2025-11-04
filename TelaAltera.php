<?php
require_once "Automoveis.php";
require_once "AutomoveisDAO.php";

$dao = new AutomoveisDAO();
$msg = "";
$carro = null;

if(isset($_POST['btBuscar'])){
    $placa = trim($_POST['placa'] ?? '');
    $carro = $dao->procurar($placa);
    if(!$carro) $msg = "Carro não encontrado!";
}

if(isset($_POST['btAlterar'])){
    $modelo = trim($_POST['modelo'] ?? '');
    $marca  = trim($_POST['marca'] ?? '');
    $placa  = trim($_POST['placa'] ?? '');
    $chassi = trim($_POST['chassi'] ?? '');

    $carro = new Automoveis($modelo, $marca, $placa, $chassi, null);
    $dao->alterar($carro);
    $msg = "Carro alterado com sucesso!";
}

if(isset($_POST['btExcluir'])){
    $placa = trim($_POST['placa'] ?? '');
    $carro = $dao->procurar($placa);
    if($carro){
        $dao->remover($carro);
        $msg = "Carro excluído com sucesso!";
        $carro = null;
    } else {
        $msg = "Carro não encontrado!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Alterar/Excluir Carros</title>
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
        <li class="nav-item"><a class="nav-link text-white" href="TelaConsulta.php">Consultar</a></li>
        <li class="nav-item"><a class="nav-link active text-white" href="TelaAltera.php">Alterar/Excluir</a></li>
      </ul>
      <a href="index.php" class="btn btn-danger">Sair</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
    <h2 class="text-danger mb-4">Alterar/Excluir Carros</h2>

    <?php if($msg): ?>
        <div class="alert <?= strpos($msg,'sucesso')!==false ? 'alert-success' : 'alert-danger' ?>"><?= $msg ?></div>
    <?php endif; ?>

    <form method="POST" class="mb-3">
        <div class="input-group">
            <input type="text" name="placa" class="form-control" placeholder="Digite a placa do carro" required>
            <button type="submit" name="btBuscar" class="btn btn-danger">Buscar</button>
        </div>
    </form>

    <?php if($carro): ?>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label text-danger">Modelo</label>
            <input type="text" name="modelo" class="form-control" value="<?= $carro->getModelo() ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label text-danger">Marca</label>
            <input type="text" name="marca" class="form-control" value="<?= $carro->getMarca() ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label text-danger">Placa</label>
            <input type="text" name="placa" class="form-control" value="<?= $carro->getPlaca() ?>" readonly>
        </div>
        <div class="mb-3">
            <label class="form-label text-danger">Chassi</label>
            <input type="text" name="chassi" class="form-control" value="<?= $carro->getChassi() ?>" required>
        </div>
        <button type="submit" name="btAlterar" class="btn btn-danger">Alterar</button>
        <button type="submit" name="btExcluir" class="btn btn-secondary">Excluir</button>
    </form>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
