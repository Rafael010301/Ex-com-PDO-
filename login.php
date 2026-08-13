<?php 
require_once "conexao.php";

if(session_status() === PHP_SESSION_NONE){
    session_start();
}

$erro = "";

if($_SERVER["REQUEST_METHOD"] === "POST"){
    $usuario = trim($_POST["nome_cliente"]);
    $senha = $_POST["senha_cliente"];

    if(!empty($usuario) && !empty($senha)){
        $sql = "SELECT * FROM clientes WHERE nome_cliente = :nome_cliente";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(":nome_cliente", $usuario);
        $stmt->execute();

        $usuarioBanco = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($usuarioBanco && password_verify($senha, $usuarioBanco["senha_cliente"])){
            // Desafio: Regeneração do ID de sessão por segurança
            session_regenerate_id(true);

            $_SESSION["id_cliente"] = $usuarioBanco['id_cliente'];
            $_SESSION["nome_cliente"] = $usuarioBanco['nome_cliente'];
            
            header("Location: index.php");
            exit;
        } else {
            $erro = "Usuário ou senha incorretos!";
        }
    } else {
        $erro = "Por favor, preencha todos os campos.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Loja Virtual</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="page-auth">
    <main class="container">
        <section class="form-card">
            <h2 class="form-title">Acesso ao Painel</h2>

            <?php if(!empty($erro)): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($erro); ?>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST" class="auth-form">
                <div class="form-group">
                    <label for="nome_cliente" class="form-label">Usuário</label>
                    <input type="text" id="nome_cliente" name="nome_cliente" class="form-input" placeholder="Digite seu usuário" required>
                </div>

                <div class="form-group">
                    <label for="senha_cliente" class="form-label">Senha</label>
                    <input type="password" id="senha_cliente" name="senha_cliente" class="form-input" placeholder="Digite sua senha" required>
                </div>

                <button type="submit" class="btn btn-primary">Entrar</button>
            </form>

            <footer class="form-footer">
                <p>Ainda não tem conta? <a href="cadastrar.php" class="form-link">Cadastre-se</a></p>
            </footer>
        </section>
    </main>
</body>
</html>