<?php
session_start();
require 'conexao.php';

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF
    if (!isset($_POST['csrf']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf'])) {
        $errors[] = 'Formulário inválido (token CSRF).';
    }

    // Sanitizar / validar
    $nome  = trim($_POST['nome']  ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($nome === '' || mb_strlen($nome) < 2) {
        $errors[] = 'Informe um nome válido (2+ caracteres).';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'E-mail inválido.';
    }

    if (empty($errors)) {
        $sql = "INSERT INTO usuarios (nome, email) VALUES (:nome, :email)";
        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':nome' => $nome, ':email' => $email]);
            $success = 'Usuário cadastrado com sucesso!';
            // limpar campos (opcional)
            $nome = $email = '';
            // renovar token (opcional)
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        } catch (PDOException $e) {
            // tratar erro de email duplicado
            if (isset($e->errorInfo[1]) && $e->errorInfo[1] == 1062) {
                $errors[] = 'Este e-mail já está cadastrado.';
            } else {
                error_log('DB Error (INSERT): ' . $e->getMessage());
                $errors[] = 'Erro ao cadastrar. Tente novamente mais tarde.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Cadastro de Usuário</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>Cadastrar Novo Usuário</h1>

  <?php if ($success): ?>
    <p style="color:green;"><?php echo htmlspecialchars($success); ?></p>
  <?php endif; ?>

  <?php if (!empty($errors)): ?>
    <ul style="color:red;">
      <?php foreach ($errors as $err): ?>
        <li><?php echo htmlspecialchars($err); ?></li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>

  <form action="index.php" method="POST">
    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
    <label for="nome">Nome:</label><br>
    <input type="text" id="nome" name="nome" required value="<?php echo isset($nome) ? htmlspecialchars($nome) : ''; ?>"><br><br>

    <label for="email">E-mail:</label><br>
    <input type="email" id="email" name="email" required value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>"><br><br>

    <button type="submit">Cadastrar</button>
  </form>

  <p><a href="list.php">Ver usuários cadastrados</a></p>
</body>
</html>
