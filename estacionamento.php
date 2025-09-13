<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST">
        <label>Informe o tipo do veiculo</label></br>
        <input type="text" name="veiculo" placeholder="tipo veiculo"></br></br>
        <label>Informe quantidade de horas que voce permaneceu</label></br>
        <input type="number" name="horas" placeholder="hora"></br></br>
        
        <input type="submit" name="enviar" value="Salvar">
    </form>

    <?php
    
    
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
           $veiculo = $_POST['veiculo'];
           $horas = $_POST['horas'];
           

        }
        
    if($veiculo == "moto"){
if($horas < 1){
echo(3.00);
}else if($horas == 1 && $horas < 3){
echo(5.00);
}else{
echo(7.00);
}

}

if($veiculo == "carro"){
if($horas < 1){
echo(6.00);
}else if($horas == 1 && $horas < 3){
echo(10.00);
}else{
echo(15.00);
}

}
        
    ?>
</body>
</html>

