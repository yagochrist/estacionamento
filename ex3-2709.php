<?php
$host = "localhost";
$porta = "5432";
$database = "ex3-2709";
$usuario = "postgres";
$senha = "postgres";

$dsn = "pgsql:host=$host;port=$porta;dbname=$database";
$conexao = new PDO($dsn, $usuario, $senha);

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $data_nascimento = $_POST['data_nascimento'];
    $nome = $_POST['nome'];
    $salario = $_POST['salario'];
    $sql = "INSERT INTO funcionarios (data_nascimento, nome, salario) VALUES (?, ?, ?)";
    $stmt = $conexao->prepare($sql);
    $stmt->execute([$data_nascimento, $nome, $salario]);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Funcionários</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f6ff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background: #fff;
            padding: 25px 35px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            width: 350px;
        }
        h2 { text-align: center; margin-bottom: 20px; color: #333; }
        form { display: flex; flex-direction: column; gap: 15px; }
        label { font-weight: bold; color: #444; margin-bottom: 5px; }
        input {
            padding: 10px; border: 1px solid #ccc; border-radius: 8px;
            outline: none; font-size: 14px; transition: border-color 0.2s;
        }
        input:focus { border-color: #ff0000ff; }
        button {
            padding: 12px; background: #ff0000ff; color: white;
            border: none; border-radius: 8px; font-size: 15px;
            cursor: pointer; transition: background 0.3s;
        }
        button:hover { background: #b30000ff; }
    </style>
</head>
<body>
  <div class="container">
    <h2>Cadastro de Funcionários</h2>
    <form method="post">
      <label for="data_nascimento">Data de Nascimento:</label>
      <input type="date" id="data_nascimento" name="data_nascimento" required>

      <label for="nome">Nome:</label>
      <input type="text" id="nome" name="nome" required>

      <label for="salario">Salário:</label>
      <input type="number" step="0.01" id="salario" name="salario" required>

      <button type="submit">Salvar</button>
    </form>
  </div>
</body>
</html>
