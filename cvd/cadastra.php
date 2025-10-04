<?php
$host = "localhost";
$porta = "5432";
$database = "cadastroCompleto";
$usuario = "postgres";
$senha_db = "postgres";

try {
    $dsn = "pgsql:host=$host;port=$porta;dbname=$database";
    $conexao = new PDO($dsn, $usuario, $senha_db, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die("Erro ao conectar ao banco de dados: " . $e->getMessage());
}

$mensagem = "";
if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $nome = trim(filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_STRING));
    $senha_form = trim($_POST['cpf'] ?? '');

    if ($nome === "" || $senha_form === "") {
        $mensagem = "Preencha todos os campos.";
    } else {
        $senha_hash = password_hash($senha_form, PASSWORD_DEFAULT);

        try {
            $sql = "INSERT INTO cadastros (nome, cpf, email, telefone) VALUES (?, ?, ?, ?)";
            $stmt = $conexao->prepare($sql);
            $stmt->execute([$nome, $senha_hash, $_POST['email'], $_POST['telefone']]);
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

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" />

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
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            width: 350px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        label {
            font-weight: bold;
            color: #444;
            margin-bottom: 5px;
        }

        input {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
            transition: border-color 0.2s;
            width: 100%;
        }

        input:focus {
            border-color: #000;
        }

        .input-senha {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-senha input {
            width: 100%;
            padding-right: 40px;
        }

        .toggle-btn {
            position: absolute;
            right: 10px;
            background: none;
            border: none;
            cursor: pointer;
            color: #555;
            font-size: 22px;
            display: flex;
            align-items: center;
        }

        .toggle-btn:hover {
            color: #000;
        }

        button[type="submit"] {
            padding: 12px;
            background: #000;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            cursor: pointer;
            transition: background 0.3s;
        }

        button[type="submit"]:hover {
            background: #222;
        }

        .msg {
            text-align: center;
            color: #333;
            margin-top: 10px;
        }

        .material-symbols-outlined {
            font-size: 24px;
            user-select: none;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Cadastro de Visitantes</h2>

        <?php if (!empty($mensagem)): ?>
            <div class="msg"><?php echo htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>

        <form method="post" autocomplete="off">
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" required>

            <label for="cpf">Senha:</label>
            <div class="input-senha">
                <input type="password" id="cpf" name="cpf" required autocomplete="new-password">
                <button type="button" class="toggle-btn" onclick="mostrarSenha()">
                    <span class="material-symbols-outlined" id="iconeOlho">visibility_off</span>
                </button>
            </div>

            <label for="email">E-mail:</label>
            <input type="email" id="email" name="email" required placeholder="exemplo@dominio.com">

            <label for="telefone">Telefone:</label>
            <input type="tel" id="telefone" name="telefone" placeholder="(00) 00000-0000" required>
            <button type="submit">Salvar</button>
            <div style="display: flex; justify-content: center; gap: 16px; margin-top: 10px;">
                <a href="http://localhost/cvd/index.html">voltar</a>
                <a href="http://localhost/cvd/tabela.php">tabela</a>
            </div>

        </form>
    </div>

    <script>
        function mostrarSenha() {
            const senhaInput = document.getElementById('cpf');
            const icone = document.getElementById('iconeOlho');

            if (senhaInput.type === 'password') {
                senhaInput.type = 'text';
                icone.textContent = 'visibility';
            } else {
                senhaInput.type = 'password';
                icone.textContent = 'visibility_off';
            }
        }
    </script>
</body>

</html>