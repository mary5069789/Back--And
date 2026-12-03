<?php

session_start();

if (!isset($_SESSION["pessoas"])) {
    header("Location: loginn.html");
    exit;
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Bicho Bom </title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>

    <div class="container">

        <h1>Bicho Bom </h1>

        <h2>Bem-vindo, <?php echo $_SESSION["pet"]; ?>!</h2>

        <p>Você está conectado ao sistema.</p>

        <a href="cadastrar.html">Cadastrar Pets</a>

        <br><br>

        <a href="lista_pets.php">Pets cadastrados-Lista</a>

        <br><br>

        <a href="logout.php">🏃‍♀️‍➡️Sair</a>

    </div>

</body>
</html>