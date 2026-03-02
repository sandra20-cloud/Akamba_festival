<?php
$host = 'localhost';
$dbname = 'phpmyadmin';   // ← change only if name is different
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<div style='background:#d4edda;color:#155724;padding:15px;border:1px solid #c3e6cb;border-radius:4px;margin:20px 0;'>";
    echo "✅ Database connected successfully!";
    echo "</div>";
} catch (PDOException $e) {
    echo "<div style='background:#f8d7da;color:#721c24;padding:15px;border:1px solid #f5c6cb;border-radius:4px;margin:20px 0;'>";
    echo "❌ Connection failed: " . $e->getMessage();
    echo "</div>";
    die();
}