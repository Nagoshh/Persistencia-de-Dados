<?php
session_start();
require 'conexao.php';

// Buscar todos os usuários
$stmt = $pdo->query("SELECT id, nome, email, created_at FROM usuarios ORDER BY id DESC");
$usuarios = $stmt->fetchAll();
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Lista de Usuários</title>
</head>
<body>
  <h1>Usuários</h1>
  <p><a href="index.php">Cadastrar novo</a></p>

  <?php if (empty($usuarios)): ?>
    <p>Nenhum usuário cadastrado.</p>
  <?php else: ?>
    <table border="1" cellpadding="6" cellspacing="0">
      <thead>
        <tr><th>ID</th><th>Nome</th><th>E-mail</th><th>Criado</th><th>Ações</th></tr>
      </thead>
      <tbody>
      <?php foreach ($usuarios as $u): ?>
        <tr>
          <td><?php echo $u['id']; ?></td>
          <td><?php echo htmlspecialchars($u['nome']); ?></td>
          <td><?php echo htmlspecialchars($u['email']); ?></td>
          <td><?php echo $u['created_at']; ?></td>
          <td>
            <a href="edit.php?id=<?php echo $u['id']; ?>">Editar</a>
            |
            <form action="delete.php" method="POST" style="display:inline" onsubmit="return confirm('Tem certeza que deseja excluir este usuário?');">
              <input type="hidden" name="id" value="<?php echo $u['id']; ?>">
              <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
              <button type="submit">Excluir</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</body>
</html>
