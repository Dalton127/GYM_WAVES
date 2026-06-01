<?php
include 'db.php';
$message = '';
if (!empty($_GET['message'])) {
    $message = htmlspecialchars($_GET['message']);
}
if (!empty($_GET['mark_paid'])) {
    $id = (int) $_GET['mark_paid'];
    $conn->query("UPDATE athletes SET status_paid = 1 WHERE id = {$id}");
    header('Location: notifications.php?message=Atleta+marcado+como+pago');
    exit;
}
$unpaid = $conn->query('SELECT * FROM athletes WHERE status_paid = 0 ORDER BY enrollment_date DESC');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Notificações - GYM Waves</title>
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
      <h2>Notificações de Pagamento</h2>
      <p>Listagem dos atletas que ainda não pagaram o valor do plano.</p>
    </section>
    <?php if ($message): ?>
      <div class="message"><?php echo $message; ?></div>
    <?php endif; ?>
    <section class="card">
      <h2>Atletas sem pagamento</h2>
      <?php if ($unpaid->num_rows === 0): ?>
        <p>Nenhum atleta em aberto no momento.</p>
      <?php else: ?>
        <div class="table-wrapper">
          <table>
            <thead>
              <tr><th>Nome</th><th>Inscrição</th><th>Valor devido</th><th>Status</th><th>Ações</th></tr>
            </thead>
            <tbody>
              <?php while ($row = $unpaid->fetch_assoc()): ?>
                <tr>
                  <td><?php echo htmlspecialchars($row['name']); ?></td>
                  <td><?php echo htmlspecialchars($row['enrollment_date']); ?></td>
                  <td>R$ <?php echo number_format($row['amount_paid'], 2, ',', '.'); ?></td>
                  <td class="status-unpaid">Aguardando pagamento</td>
                  <td>
                    <a class="button-secondary" href="edit_athlete.php?id=<?php echo $row['id']; ?>">Editar</a>
                    <a class="button-secondary" href="notifications.php?mark_paid=<?php echo $row['id']; ?>">Marcar pago</a>
                  </td>
                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </section>
  </main>
  <footer>
    <p>GYM Waves &copy; 2026</p>
  </footer>
</body>
</html>
