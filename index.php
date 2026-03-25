<?php
 
    include("conexao.php"); //incluindo o conexao
    $sql = "SELECT * FROM produtos ORDEM BY id Desc";
    $resultado = mysqli_query($conexao, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIS BRAYA</title>
</head>
<body>
    <h1>Cadastro</h1>
    <form action="salvar.php" method="post">
            <label>Nome:</label>
            <input type ="text" name="nome" required>
            <label>Preço:</label>
            <input type ="number" name="preco" required>
        </form>
</body>
</html>