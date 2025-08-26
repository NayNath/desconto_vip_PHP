<?php

$compra = filter_input(INPUT_GET,"compra", FILTER_VALIDATE_FLOAT);
$vip = $_GET["vip"];

if($vip == "sim" ){
    $desconto =($compra*10)/100;
    $valorDesconto = $compra - $desconto;
    $mensagem = $_GET["nome"]." O valor do seu desconto é de: R$". $valorDesconto;
}
else{
    $mensagem = $_GET["nome"]." O valor da sua compra é de: R$". $compra;
}

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Valor compra</title>
    <link rel="stylesheet" href="./../css/estilo.css">
</head>
<body>
    <h1> Valor da sua compra</h1>
    <div id="valor">
        <p>
            <?php echo $mensagem; ?>
        </p>
        
    </div>
</body>
</html>