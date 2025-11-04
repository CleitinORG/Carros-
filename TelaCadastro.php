<?php
require_once "Automoveis.php";
require_once "AutomoveisDAO.php";
require_once "Imagem.php";

$dao = new AutomoveisDAO();
$msg = "";

if(isset($_POST['btSalvar'])){

    $modelo = trim($_POST['modelo'] ?? '');
    $marca  = trim($_POST['marca'] ?? '');
    $placa  = trim($_POST['placa'] ?? '');
    $chassi = trim($_POST['chassi'] ?? '');

    if($modelo && $marca && $placa && $chassi){

        $nomeArquivo = null;
        if(isset($_FILES['arquivo']) && $_FILES['arquivo']['name'] != ''){
            $img = new Imagem();
            if($img->salvar($_FILES['arquivo'])){
                $nomeArquivo = $img->getNomeArquivo();
            }
        }


        $carro = new Automoveis(
            $modelo,
            $marca,
            $placa,
            $chassi,
            $nomeArquivo
        );

        $dao->adicionar($carro);
        $msg = "Carro cadastrado com sucesso!";
    } else {
        $msg = "Preencha todos os campos obrigatórios!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cadastro de Carros</title>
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
        <li class="nav-item"><a class="nav-link text-white" href="home.php">Home</a></li>
        <li class="nav-item"><a class="nav-link active text-white" href="TelaCadastro.php">Cadastrar</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="TelaConsulta.php">Consultar</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="TelaAltera.php">Alterar/Excluir</a></li>
      </ul>
      <a href="index.php" class="btn btn-danger">Sair</a>
    </div>
  </div>
</nav>

<div class="container mt-4">

    <h2 class="text-danger mb-4">Cadastro de Carros</h2>

    <?php if($msg): ?>
        <div class="alert <?= strpos($msg,'sucesso')!==false ? 'alert-success' : 'alert-danger' ?>"><?= $msg ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label text-danger">Modelo</label>
            <input type="text" name="modelo" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label text-danger">Marca</label>
            <input type="text" name="marca" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label text-danger">Placa</label>
            <input type="text" name="placa" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label text-danger">Chassi</label>
            <input type="text" name="chassi" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label text-danger">Imagem</label>
            <input type="file" name="arquivo" class="form-control">
        </div>
        <button type="submit" name="btSalvar" class="btn btn-danger">Salvar</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
