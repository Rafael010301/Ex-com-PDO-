<?php 
require_once "conexao.php"; // Corrigido o include (sem acento)

$mensagem = "";
$tipoMensagem = "";

if($_SERVER["REQUEST_METHOD"] === "POST"){
    $usuario = trim($_POST["nome_cliente"]);
    $senha = $_POST["senha_cliente"];
  
    if(!empty($usuario) && !empty($senha)){
        try {
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

            $sql = "INSERT INTO clientes(nome_cliente, senha_cliente) VALUES (:nome_cliente, :senha_cliente)";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(":nome_cliente", $usuario);
            $stmt->bindParam(":senha_cliente", $senhaHash);

            if($stmt->execute()){
                $mensagem = "Usuário cadastrado com sucesso! <a href='login.php'>Ir para Login</a>";
                $tipoMensagem = "success";
            }
        } catch(PDOException $e){
            $mensagem = "Erro ao cadastrar: Usuário já existe!";
            $tipoMensagem = "error";
        }
    } else {
        $mensagem = "Por favor, preencha todos os dados corretamente...";
        $tipoMensagem = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Loja Virtual</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="page-auth">
    <main class="container">
        <section class="form-card">
            <h2 class="form-title">Criar Conta</h2>
            
            <?php if(!empty($mensagem)): ?>
                <div class="alert alert-<?php echo $tipoMensagem; ?>">
                    <?php echo $mensagem; ?>
                </div>
            <?php endif; ?>

            <form action="cadastrar.php" method="POST" class="auth-form">
                <div class="form-group">
                    <label for="nome_cliente" class="form-label">Nome de Usuário</label>
                    <input type="text" id="nome_cliente" name="nome_cliente" class="form-input" placeholder="Digite seu usuário" required>
                </div>

                <div class="form-group">
                    <label for="senha_cliente" class="form-label">Senha</label>
                    <input type="password" id="senha_cliente" name="senha_cliente" class="form-input" placeholder="Digite sua senha" required>
                </div>

                <button type="submit" class="btn btn-primary">Cadastrar</button>
            </form>

            <footer class="form-footer">
                <p>Já possui uma conta? <a href="login.php" class="form-link">Faça Login</a></p>
            </footer>
        </section>
    </main>
</body>
</html>