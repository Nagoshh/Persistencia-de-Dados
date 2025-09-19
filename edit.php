<?php
session_start();
require 'conexao.php';

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$errors = [];
$success = '';

// obter id
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // atualizar
    if (!isset($_POST['csrf']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf'])) {
        $errors[] = 'Token CSRF inválido.';
    }

    $id = (int) ($_POST['id'] ?? 0);
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($nome === '' || mb_strlen($nome) < 2) $errors[] = 'Nome inválido.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email inválido.';

    if (empty($errors)) {
        try {
            $sql = "UPDATE usuarios SET nome = :nome, email = :email WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':nome' => $nome, ':email' => $email, ':id' => $id]);
            $success = 'Usuário atualizado com sucesso.';
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        } catch (PDOException $e) {
            if (isset($e->errorInfo[1]) && $e->errorInfo[1] == 1062) {
                $errors[] = 'E-mail já está em uso por outro registro.';
            } else {
                error_log('DB Error (UPDATE): ' . $e->getMessage());
                $errors[] = 'Erro ao atualizar.';
            }
        }
    }
}

// buscar dados atuais (GET)
$stmt = $pdo->prepare("SELECT id, nome, email FROM usuarios WHERE id = :id");
$stmt->execute([':id' => $id]);
$usuario = $stmt->fetch();

if (!$usuario) {
    die('Usuário não encontrado.');
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Editar Usuário</title>
</head>
<body>
  <h1>Editar Usuário</h1>
  <?php if ($success): ?><p style="color:green;"><?php echo htmlspecialchars($success); ?></p><?php endif; ?>
  <?php if (!empty($errors)): ?><ul style="color:red;"><?php foreach ($errors as $e) echo "<li>".htmlspecialchars($e)."</li>"; ?></ul><?php endif; ?>

  <form action="edit.php" method="POST">
    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
    <input type="hidden" name="id" value="<?php echo $usuario['id']; ?>">
    <label>Nome:</label><br>
    <input type="text" name="nome" required value="<?php echo htmlspecialchars($usuario['nome']); ?>"><br><br>

    <label>E-mail:</label><br>
    <input type="email" name="email" required value="<?php echo htmlspecialchars($usuario['email']); ?>"><br><br>

    <button type="submit">Salvar</button>
  </form>

  <p><a href="list.php">Voltar à lista</a></p>
</body>
</html>
