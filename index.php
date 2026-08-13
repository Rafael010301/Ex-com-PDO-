<?php
require_once "auth.php";

if (isset($_GET['escolha'])) {
    $temaSelecionado = $_GET['escolha'];
    setcookie('tema_preferido', $temaSelecionado, time() + (86400 * 30), "/");
    header("Location: index.php");
    exit;
}

$temaAtual = $_COOKIE['tema_preferido'] ?? 'claro';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel do Cliente</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="tema-<?php echo htmlspecialchars($temaAtual); ?>">

    <header class="dashboard-header">
        <h1>Painel do Cliente</h1>
        
        <div class="theme-switch">
            <span>Tema: </span>
            <a href="index.php?escolha=claro" class="btn btn-theme">Claro</a>
            <a href="index.php?escolha=escuro" class="btn btn-theme">Escuro</a>
        </div>
    </header>

    <main class="dashboard-content">
        <div class="card-welcome">
            <h2>Bem-vindo(a)!</h2>
            <p>Olá, <strong><?php echo htmlspecialchars($_SESSION["nome_cliente"]); ?></strong>. Você está logado com sucesso.</p>
            
            <div class="action-area">
                <a href="logout.php" class="btn btn-danger">Sair do Sistema (Logout)</a>
            </div>
        </div>
    </main>

</body>
</html>