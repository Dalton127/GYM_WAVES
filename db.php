<?php
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$dbname = 'gym_waves';

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die('Conexão falhou: ' . $conn->connect_error);
}
$conn->set_charset('utf8mb4');
?>
