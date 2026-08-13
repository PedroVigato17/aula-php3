<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    require_once "auth.php";
    if (!isset($_SESSION['nome'])) {
    header("Location: login.php");
    exit;
}
    ?>
    <h2>Dentro da biblioteca</h2>
    <p>Olá, <?php echo htmlspecialchars($_SESSION["nome"]);?>! você está logado na biblioteca</p>
    <p><a href="logout.php">Sair do sistema</a></p>
</body>
</html>