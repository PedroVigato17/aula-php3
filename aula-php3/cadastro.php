<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
require_once "conexao.php";
if($_SERVER["REQUEST_METHOD"]==="POST") {
    $nome=trim($_POST["nome"] ?? '');
    $senha=$_POST["senha"] ?? '';
    if(!empty($nome) && !empty($senha)){
        try{
            $senhahash=password_hash($senha, PASSWORD_DEFAULT);
            //$sql="INSERT INTO leitores (nome, senha) VALUES(:usuario, :senha)";
            $stmt=$pdo->prepare("INSERT INTO leitores (nome, senha) VALUES(:nome, :senha)");
            $stmt->bindParam(":nome", $nome);
            $stmt->bindParam(":senha", $senhahash);
            if($stmt->execute()){
                echo"Usuário cadastrado com sucesso! <a href='login.php'>Ir para o login</a>";
            } 
            }catch (PDOException $e){
                echo "Erro ao cadastrar: este usuario já existe. ";
            }
            
        }
    } else {
        echo "Por favor preencha todos os campos";
    }
    ?>
    <h2>Cadastre-se agora</h2>
    <form method="POST" action="cadastro.php">
        <input type="text" name="nome" placeholder="Nome">
        <input type="text" name="senha" placeholder="Senha">
        <button type="submit">Cadastrar-se</button>
</form>
</body>
</html>