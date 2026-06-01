<?php
include 'db.php';
$message = '';
if (!empty($_GET['message'])) {
    $message = htmlspecialchars($_GET['message']);
}
if (!empty($_GET['delete_personal'])) {
    $id = (int) $_GET['delete_personal'];
    $conn->query("DELETE FROM personals WHERE id = {$id}");
    header('Location: register.php?message=Personal+removido+com+sucesso');
    exit;
}
if (!empty($_GET['delete_athlete'])) {
    $id = (int) $_GET['delete_athlete'];
    $conn->query("DELETE FROM athletes WHERE id = {$id}");
    header('Location: register.php?message=Atleta+removido+com+sucesso');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['form_type']) && $_POST['form_type'] === 'personal') {
        $name = $conn->real_escape_string(trim($_POST['name']));
        $specialty = $conn->real_escape_string(trim($_POST['specialty']));
        $phone = $conn->real_escape_string(trim($_POST['phone']));
        if ($name && $specialty) {
            $conn->query("INSERT INTO personals (name, specialty, phone) VALUES ('{$name}', '{$specialty}', '{$phone}')");
            $message = 'Personal trainer cadastrado com sucesso.';
        } else {
            $message = 'Preencha o nome e a especialidade do personal.';
        }
    }
    if (!empty($_POST['form_type']) && $_POST['form_type'] === 'athlete') {
        $name = $conn->real_escape_string(trim($_POST['name']));
        $enrollment_date = $conn->real_escape_string(trim($_POST['enrollment_date']));
        $amount_paid = number_format((float) $_POST['amount_paid'], 2, '.', '');
        $status_paid = isset($_POST['status_paid']) && $_POST['status_paid'] === '1' ? 1 : 0;
        if ($name && $enrollment_date) {
            $conn->query("INSERT INTO athletes (name, enrollment_date, amount_paid, status_paid) VALUES ('{$name}', '{$enrollment_date}', '{$amount_paid}', '{$status_paid}')");
            $message = 'Atleta cadastrado com sucesso.';
        } else {
            $message = 'Preencha o nome e a data de inscrição do atleta.';
        }
    }
}
$personals = $conn->query('SELECT * FROM personals ORDER BY created_at DESC');
$athletes = $conn->query('SELECT * FROM athletes ORDER BY created_at DESC');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cadastro - GYM Waves</title>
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
      <h2>Cadastro de Personal e Atletas</h2>
      <p>Registre novos profissionais e atletas com data de inscrição e valor pago.</p>
    </section>
    <?php if ($message): ?>
      <div class="message"><?php echo $message; ?></div>
    <?php endif; ?>
    <div class="form-grid">
      <form method="post" action="register.php">
        <h2>Cadastrar Personal</h2>
        <input type="hidden" name="form_type" value="personal">
        <label>Nome</label>
        <input type="text" name="name" required>
        <label>Especialidade</label>
        <input type="text" name="specialty" required>
        <label>Telefone</label>
        <input type="text" name="phone" placeholder="(XX) XXXXX-XXXX">
        <button type="submit">Salvar Personal</button>
      </form>
      <form method="post" action="register.php">
        <h2>Cadastrar Atleta</h2>
        <input type="hidden" name="form_type" value="athlete">
        <label>Nome</label>
        <input type="text" name="name" required>
        <label>Data de inscrição</label>
        <input type="date" name="enrollment_date" required>
        <label>Valor pago</label>
        <input type="number" name="amount_paid" step="0.01" min="0" value="0.00">
        <label>Status de pagamento</label>
        <select name="status_paid">
          <option value="0">Não pagou</option>
          <option value="1">Pago</option>
        </select>
        <button type="submit">Salvar Atleta</button>
      </form>
    </div>
    <section class="card">
      <h2>Últimos personals</h2>
      <div class="table-wrapper">
        <table>
          <thead>
            <tr><th>Nome</th><th>Especialidade</th><th>Telefone</th><th>Ações</th></tr>
          </thead>
          <tbody>
          <?php while ($row = $personals->fetch_assoc()): ?>
            <tr>
              <td><?php echo htmlspecialchars($row['name']); ?></td>
              <td><?php echo htmlspecialchars($row['specialty']); ?></td>
              <td><?php echo htmlspecialchars($row['phone']); ?></td>
              <td>
                <a class="button-secondary" href="edit_personal.php?id=<?php echo $row['id']; ?>">Editar</a>
                <a class="button-danger" href="register.php?delete_personal=<?php echo $row['id']; ?>" onclick="return confirm('Excluir este personal?');">Excluir</a>
              </td>
            </tr>
          <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </section>
    <section class="card">
      <h2>Últimos atletas</h2>
      <div class="table-wrapper">
        <table>
          <thead>
            <tr><th>Nome</th><th>Inscrição</th><th>Pago</th><th>Status</th></tr>
          </thead>
          <tbody>
          <?php while ($row = $athletes->fetch_assoc()): ?>
            <tr>
              <td><?php echo htmlspecialchars($row['name']); ?></td>
              <td><?php echo htmlspecialchars($row['enrollment_date']); ?></td>
              <td>R$ <?php echo number_format($row['amount_paid'], 2, ',', '.'); ?></td>
              <td class="<?php echo $row['status_paid'] ? 'status-paid' : 'status-unpaid'; ?>">
                <?php echo $row['status_paid'] ? 'Pago' : 'Não pagou'; ?>
              </td>
              <td>
                <a class="button-secondary" href="edit_athlete.php?id=<?php echo $row['id']; ?>">Editar</a>
                <a class="button-danger" href="register.php?delete_athlete=<?php echo $row['id']; ?>" onclick="return confirm('Excluir este atleta?');">Excluir</a>
              </td>
            </tr>
          <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </section>
  </main>
  <footer>
    <p>GYM Waves &copy; 2026</p>
  </footer>
</body>
</html>
