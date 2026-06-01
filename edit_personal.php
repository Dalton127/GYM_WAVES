<?php
include 'db.php';
$message = '';
if (empty($_GET['id'])) {
    header('Location: register.php?message=ID+do+personal+não+informado');
    exit;
}
$id = (int) $_GET['id'];
$result = $conn->query("SELECT * FROM personals WHERE id = {$id} LIMIT 1");
if (!$result || $result->num_rows === 0) {
    header('Location: register.php?message=Personal+não+encontrado');
    exit;
}
$personal = $result->fetch_assoc();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string(trim($_POST['name']));
    $specialty = $conn->real_escape_string(trim($_POST['specialty']));
    $phone = $conn->real_escape_string(trim($_POST['phone']));
    if ($name && $specialty) {
        $conn->query("UPDATE personals SET name = '{$name}', specialty = '{$specialty}', phone = '{$phone}' WHERE id = {$id}");
        header('Location: register.php?message=Personal+atualizado+com+sucesso');
        exit;
    }
    $message = 'Preencha o nome e a especialidade do personal.';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Editar Personal - GYM Waves</title>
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
      <h2>Editar Personal</h2>
      <p>Atualize os dados do profissional do ginásio.</p>
    </section>
    <?php if ($message): ?>
      <div class="message"><?php echo $message; ?></div>
    <?php endif; ?>
    <form method="post" action="edit_personal.php?id=<?php echo $id; ?>">
      <label>Nome</label>
      <input type="text" name="name" value="<?php echo htmlspecialchars($personal['name']); ?>" required>
      <label>Especialidade</label>
      <input type="text" name="specialty" value="<?php echo htmlspecialchars($personal['specialty']); ?>" required>
      <label>Telefone</label>
      <input type="text" name="phone" value="<?php echo htmlspecialchars($personal['phone']); ?>">
      <button type="submit">Salvar alterações</button>
    </form>
  </main>
  <footer>
    <p>GYM Waves &copy; 2026</p>
  </footer>
</body>
</html>
