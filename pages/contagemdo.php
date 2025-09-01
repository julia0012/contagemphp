<?php
$contagem = 0; //inicializando a variável
$resultadoContagem = ""; //inicializando a variável

do {
    $resultadoContagem = $resultadoContagem."<li>$contagem</li>";
    $contagem = $contagem + 2;
} while ($contagem <= 20);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contagem de 0 a 20</title>
    <link rel="stylesheet" href="../CSS/style.css">
</head>

<body> 
    <h1>Contagem do WHILE</h1>
    <ul>
  <?php echo $resultadoContagem; ?>
 </ul>
</body>

</html>
