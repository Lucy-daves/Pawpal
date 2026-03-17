<?php
// php/db.php – MySQL Database Connection
// ==========================================
// HOW TO USE:
// 1. Create a database in phpMyAdmin called: pawpal_db
// 2. Update the credentials below
// 3. Include this file in any page: include 'php/db.php';
// 4. Then use $pdo for queries
// ==========================================

define('DB_HOST', 'localhost');
define('DB_NAME', 'pawpal_db');
define('DB_USER', 'root');      // default XAMPP user
define('DB_PASS', '');          // default XAMPP password (empty)
define('DB_CHARSET', 'utf8mb4');

$dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;

$options = [
  PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
  $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
  die('<div style="font-family:sans-serif;background:#ffe0e0;padding:24px;border-radius:12px;margin:20px;color:#c0392b;">
    <strong>🔴 Database Connection Failed</strong><br/>
    ' . htmlspecialchars($e->getMessage()) . '<br/><br/>
    <small>Please check your database settings in <code>php/db.php</code> and make sure XAMPP MySQL is running.</small>
  </div>');
}
?>
