<?php

     if($_SERVER["REQUEST_METHOD"] =="POST")
     {
            setcookie("cor_fundo", $_POST["cor"],time()+3600);
            header("location: index2.php");
            exit();
    
     }
     $cor_fundo = isset($_COOKIE["cor_fundo"]) ? $_COOKIE["cor_fundo"]: "#ffff"

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cookie</title>
</head>
<body style="background-color: <?php echo $cor_fundo ?>">
    <h2> exemplo de Cookies </2>
    <form method="POST" action="">
        <label for="cor">  Personalize o fundo: </label>
        <input type ="color" value=" <?php echo $cor_fundo ?> " name="cor"><br><br>
        <button type="submit"> Selecionar</button>
    </form>
    <p><a href ="resteurar.php"> Restaurar </a><p>
    

</body>
</html>