<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST">
        <label>Informe o nome do hotel</label></br>
        <input type="text" name="nome_hotel" placeholder="nome do hotel"></br></br>
        <label>Informe seu quarto</label></br>
        <input type="number" name="quarto" placeholder="quarto"></br></br>
        
        <input type="submit" name="enviar" value="Salvar">
    </form>

    <?php
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
           $nome_hotel = $_POST['nome_hotel'];
           $quarto = $_POST['quarto'];
           


            echo ("bem-vindo(a) ao " . $nome_hotel . "! Seu quarto é o ".$quarto);


}
        
    ?>
</body>
</html>

