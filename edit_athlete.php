<?php
include 'db.php';
$message = '';
if (empty($_GET['id'])) {
    header('Location: register.php?message=ID+do+atleta+não+informado');
    exit;
}
$id = (int) $_GET['id'];
$result = $conn->query("SELECT * FROM athletes WHERE id = {$id} LIMIT 1");
if (!$result || $result->num_rows === 0) {
    header('Location: register.php?message=Atleta+não+encontrado');
    exit;
}
$athlete = $result->fetch_assoc();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string(trim($_POST['name']));
    $enrollment_date = $conn->real_escape_string(trim($_POST['enrollment_date']));
    $amount_paid = number_format((float) $_POST['amount_paid'], 2, '.', '');
    $status_paid = isset($_POST['status_paid']) && $_POST['status_paid'] === '1' ? 1 : 0;
    if ($name && $enrollment_date) {
        $conn->query("UPDATE athletes SET name = '{$name}', enrollment_date = '{$enrollment_date}', amount_paid = '{$amount_paid}', status_paid = '{$status_paid}' WHERE id = {$id}");
        header('Location: register.php?message=Atleta+atualizado+com+sucesso');
        exit;
    }
    $message = 'Preencha o nome e a data de inscrição do atleta.';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Editar Atleta - GYM Waves</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header>
    <div class="container">
      <h1>GYM Waves</h1>
      <nav>
        <a href="index.php">Início</a>
        <a href="register.php">Cadastro</a>
        <a href="notifications.php">Notificações</a>
        <a href="http://localhost:8081/phpmyadmin" target="_blank">Banco de Dados</a>
      </nav>
    </div>
  </header>
  <main class="container">
    <section class="hero">
      <h2>Editar Atleta</h2>
      <p>Atualize a inscrição, pagamento e status do atleta.</p>
    </section>
    <?php if ($message): ?>
      <div class="message"><?php echo $message; ?></div>
    <?php endif; ?>
    <form method="post" action="edit_athlete.php?id=<?php echo $id; ?>">
      <label>Nome</label>
      <input type="text" name="name" value="<?php echo htmlspecialchars($athlete['name']); ?>" required>
      <label>Data de inscrição</label>
      <input type="date" name="enrollment_date" value="<?php echo htmlspecialchars($athlete['enrollment_date']); ?>" required>
      <label>Valor pago</label>
      <input type="number" name="amount_paid" step="0.01" min="0" value="<?php echo htmlspecialchars($athlete['amount_paid']); ?>">
      <label>Status de pagamento</label>
      <select name="status_paid">
        <option value="0" <?php echo $athlete['status_paid'] ? '' : 'selected'; ?>>Não pagou</option>
        <option value="1" <?php echo $athlete['status_paid'] ? 'selected' : ''; ?>>Pago</option>
      </select>
      <button type="submit">Salvar alterações</button>
    </form>
  </main>
  <footer>
    <p>GYM Waves &copy; 2026</p>
  </footer>
</body>
</html>
