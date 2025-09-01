<?php
// $contagem = 0; //inicializando a variável
$resultadoContagem = "";
for ($contagem = 0; $contagem <= 20; $contagem=$contagem+2) {
    $resultadoContagem = $resultadoContagem."<li>$contagem</li>";
}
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
    <h1>Contagem com FOR</h1>
    <ul>
  <?php echo $resultadoContagem; ?>
 </ul>
</body>

</html>


