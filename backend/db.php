<?php
/* ──────────────────────────────────────────────
   Connexion à la base de données MySQL via PDO
   ────────────────────────────────────────────── */

$host     = 'AK-mysql-db';   // nom du conteneur MySQL (réseau Docker)
$dbname   = 'ak_vitrine';
$user     = 'root';
$password = 'root';

$db_connected = false;
$db_version   = null;
$db_error     = null;

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    $db_connected = true;
    $db_version   = $pdo->query('SELECT VERSION()')->fetchColumn();
} catch (PDOException $e) {
    $db_error = $e->getMessage();
}
