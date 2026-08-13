<?php
require_once "conexao.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$erro = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST["nome"] ?? "");
    $senha = $_POST["senha"] ?? "";
    if (!empty($nome) && !empty($senha)) {
        $sql = "SELECT * FROM leitores WHERE nome = :nome";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(":nome", $nome);
        $stmt->execute();
        $usuariobanco = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($usuariobanco && password_verify($senha, $usuariobanco["senha"])) {
            $_SESSION["id"] = $usuariobanco["id"];
            $_SESSION["nome"] = $usuariobanco["nome"]; 
            
            header("Location: index.php");
            exit;
        } else {
            $erro = "Usuário ou senha incorretos.";
        }
    } else {
        $erro = "Preencha todos os campos.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h2>Entre agora</h2>
    <?php if (!empty($erro)): ?>
        <p style="color: red;"><?php echo $erro; ?></p>
    <?php endif; ?>
    <form method="POST" action="login.php">
        <input type="text" name="nome" placeholder="Nome" required>
        <input type="password" name="senha" placeholder="Senha" required>
        <button type="submit">Entrar</button>
    </form>
</body>
</html>