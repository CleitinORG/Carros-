<?php
$erro = false;

function logar($usuario, $senha){
    global $erro;

    // Usuário e senha fixos (padrão do seu exemplo)
    if($usuario === "carros" && $senha === "anfibios"){
        header("Location: home.php");
        exit;
    } else {
        $erro = true;
    }
}

// Verifica se o formulário foi enviado
if(isset($_POST['btLogar'])){
    $usuario = $_POST['usuario'] ?? '';
    $senha   = $_POST['senha'] ?? '';

    if(!empty($usuario) && !empty($senha)){
        logar($usuario, $senha);
    } else {
        $erro = true;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark text-white d-flex justify-content-center align-items-center" style="height: 100vh;">

<div class="card bg-black border-danger shadow-lg p-4" style="width: 350px; border-radius: 12px;">

    <div class="text-center mb-3">
        <img src="./img/logo.png" alt="Logo" class="img-fluid" style="max-width: 120px;">
    </div>

    <h3 class="text-center mb-4 text-danger fw-bold">Login</h3>

    <form action="" method="POST">

        <?php if($erro): ?>
            <div class="alert alert-danger text-center">Usuário ou senha inválidos!</div>
        <?php endif; ?>

        <div class="mb-3">
            <label class="form-label text-white">Usuário</label>
            <input type="text" name="usuario" class="form-control bg-dark text-white border-danger" required>
        </div>

        <div class="mb-3">
            <label class="form-label text-white">Senha</label>
            <input type="password" name="senha" class="form-control bg-dark text-white border-danger" required>
        </div>

        <button type="submit" name="btLogar" class="btn btn-danger w-100 fw-semibold">Entrar</button>

    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
