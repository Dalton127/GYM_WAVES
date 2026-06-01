<?php
include 'db.php';
$personalCount = $conn->query('SELECT COUNT(*) AS total FROM personals')->fetch_assoc()['total'] ?: 0;
$athleteCount = $conn->query('SELECT COUNT(*) AS total FROM athletes')->fetch_assoc()['total'] ?: 0;
$unpaidCount = $conn->query('SELECT COUNT(*) AS total FROM athletes WHERE status_paid = 0')->fetch_assoc()['total'] ?: 0;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GYM Waves</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header>
    <div class="container">
      <h1>GYM Waves</h1>
      <p>O seu sistema simples para gerenciar personal trainers, atletas e notificações de pagamentos.</p>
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
      <h2>Bem-vindo ao GYM Waves</h2>
      <p>Controle a academia com visual moderno, registros de pagamento dos atletas e a gestão dos profissionais.</p>
    </section>
    <section class="grid">
      <div class="card">
        <img src="images/dumbbell.svg" alt="Halteres e equipamentos de academia">
        <h3>Equipamentos do Gym</h3>
        <p>Veja os equipamentos usados no treino: halteres, anilhas, esteira e aparelhos de musculação.</p>
      </div>
      <div class="card">
        <img src="images/treadmill.svg" alt="Esteira e treino cardiovascular">
        <h3>Área de Treinamento</h3>
        <p>Seu app ajuda a monitorar quem já pagou e quem precisa receber alerta de cobrança.</p>
      </div>
      <div class="card">
        <h3>Estatísticas Rápidas</h3>
        <p>Personals cadastrados: <strong><?php echo $personalCount; ?></strong></p>
        <p>Atletas cadastrados: <strong><?php echo $athleteCount; ?></strong></p>
        <p>Athletes sem pagamento: <strong><?php echo $unpaidCount; ?></strong></p>
      </div>
    </section>
  </main>
  <footer>
    <p>GYM Waves &copy; 2026 - Sistema integrado com XAMPP/MySQL</p>
  </footer>
</body>
</html>
