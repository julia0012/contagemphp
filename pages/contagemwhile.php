<?php
 $contagem = 0; //inicializando a variável
 $resultadoContagem = ""; //inicializando a variável
 while ($contagem <= 20) {
     $resultadoContagem .= "<li>$contagem</li>";
     //$contagem=$contagem + 2;
     $contagem += 2;
 }
 

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contagem de 0 a 20</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body> 
    <h1>Contagem com WHILE</h1>
    <ul>
  <?php echo $resultadoContagem; ?>
 </ul>
</body>

</html>
