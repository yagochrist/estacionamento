<?php
$host = "localhost";
$porta = "5432";
$database = "ex1-2709";
$usuario = "postgres";
$senha_db = "postgres";

try {
    $dsn = "pgsql:host=$host;port=$porta;dbname=$database";
    $conexao = new PDO($dsn, $usuario, $senha_db, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    // Em produção mostre mensagem genérica e logue o erro
    die("Erro ao conectar ao banco de dados: " . $e->getMessage());
}

$mensagem = "";
if ($_SERVER['REQUEST_METHOD'] === "POST") {
    // pega os valores com mais segurança
    $nome = trim(filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_STRING));
    $senha_form = trim($_POST['cpf'] ?? ''); // mantendo o name 'cpf' para compatibilidade com seu BD

    if ($nome === "" || $senha_form === "") {
        $mensagem = "Preencha todos os campos.";
    } else {
        // hash da senha antes de salvar (bcrypt)
        $senha_hash = password_hash($senha_form, PASSWORD_DEFAULT);

        try {
            $sql = "INSERT INTO visitantes (nome, cpf) VALUES (?, ?)";
            $stmt = $conexao->prepare($sql);
            $stmt->execute([$nome, $senha_hash]);

            $mensagem = "Cadastro salvo com sucesso.";
        } catch (PDOException $e) {
            $mensagem = "Erro ao salvar no banco: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Visitantes</title>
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
        input:focus { border-color: #00ffeaff; }
        button {
            padding: 12px; background: #00ffeaff; color: white;
            border: none; border-radius: 8px; font-size: 15px;
            cursor: pointer; transition: background 0.3s;
        }
        button:hover { background: #00ffeaff; }
        .msg { text-align: center; color: #333; margin-top: 10px; }
    </style>
</head>
<body>
  <div class="container">
    <h2>Cadastro de Visitantes</h2>

    <?php if ($mensagem): ?>
      <div class="msg"><?php echo htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <form method="post" autocomplete="off">
      <label for="nome">Nome:</label>
      <input type="text" id="nome" name="nome" required>

      <label for="cpf">Senha:</label>
      <!-- Aqui: type="password" deixa o valor oculto -->
      <input type="password" id="cpf" name="cpf" required autocomplete="new-password">

      <button type="submit">Salvar</button>
    </form>
  </div>
</body>
</html>
