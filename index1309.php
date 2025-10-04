<?php
$host = "localhost";
$porta = "5432";
$database = "php2709";
$usuario = "postgres";
$senha = "postgres";

$dsn = "pgsql:host=$host;port=$porta;dbname=$database";
$conexao = new PDO($dsn, $usuario, $senha);

if($_SERVER['REQUEST_METHOD'] == "POST"){
    $timea = $_POST['timea'];
    $timeb = $_POST['timeb'];
    $sql = "INSERT INTO placar(timea, timeb) VALUES (?, ?)";
    $stmt = $conexao->prepare($sql);
    $stmt->execute([$timea, $timeb]);
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
  <h2>Formulário de Times</h2>
  <form method="post">
    <label for="timea">Time A:</label>
    <input type="text" id="timeA" name="timea" required>
    <br><br>

    <label for="timeb">Time B:</label>
    <input type="text" id="timeB" name="timeb" required>
    <br><br>

    <button type="submit">Enviar</button>
  </form>
</body>
</html>