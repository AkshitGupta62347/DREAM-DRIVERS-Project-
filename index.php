<?php
// ============================================
// setup.php  –  First-run installer
// ⚠️  DELETE THIS FILE after first use.
// ============================================

// ── PRODUCTION GUARD ──────────────────────────────────────────────────────
// If an admin already exists, refuse to run setup again.
// This prevents anyone from overwriting the admin account after initial setup.
require_once __DIR__ . '/includes/db.php';

try {
    $guard = getDB()->query('SELECT COUNT(*) FROM admin_users')->fetchColumn();
    if ((int)$guard > 0) {
        http_response_code(403);
        die('<h2 style="font-family:system-ui;color:#c00;padding:40px">
            ⛔ Setup already complete.<br>
            <small style="font-size:14px;color:#555">Delete setup.php from the server immediately.</small>
        </h2>');
    }
} catch (\PDOException $e) {
    // Table may not exist yet — allow setup to continue
}
// ─────────────────────────────────────────────────────────────────────────

$messages = [];
$error    = false;

try {
    $db = getDB();

    // --- Create admin_users table ---
    $db->exec("
        CREATE TABLE IF NOT EXISTS admin_users (
            id         INT AUTO_INCREMENT PRIMARY KEY,
            username   VARCHAR(100) NOT NULL UNIQUE,
            password   VARCHAR(255) NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci
    ");
    $messages[] = '✅ Table <strong>admin_users</strong> ready.';

    // --- Create student_applications table ---
    $db->exec("
        CREATE TABLE IF NOT EXISTS student_applications (
            id          INT AUTO_INCREMENT PRIMARY KEY,
            full_name   VARCHAR(255) NOT NULL,
            email       VARCHAR(255) NOT NULL,
            course      VARCHAR(255) NOT NULL,
            message     TEXT,
            status      ENUM('Pending','Approved','Declined') DEFAULT 'Pending',
            applied_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at  DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci
    ");
    $messages[] = '✅ Table <strong>student_applications</strong> ready.';

    // --- Insert default admin (skip if exists) ---
    $defaultPassword = 'Admin@1234';
    $hash = password_hash($defaultPassword, PASSWORD_BCRYPT, ['cost' => 12]);

    $stmt = $db->prepare("
        INSERT IGNORE INTO admin_users (username, password)
        VALUES ('admin', ?)
    ");
    $stmt->execute([$hash]);

    if ($stmt->rowCount() > 0) {
        $messages[] = '✅ Default admin created → username: <code>admin</code> / password: <code>Admin@1234</code>';
        $messages[] = '⚠️ <strong>Change the default password immediately after first login!</strong>';
    } else {
        $messages[] = 'ℹ️ Admin user already exists – skipped.';
    }

    $messages[] = '<br><strong>Setup complete!</strong> Delete <code>setup.php</code> from your server, then <a href="index.php">go to the CMS</a>.';

} catch (\PDOException $e) {
    $error    = true;
    $messages[] = '❌ Database error: ' . htmlspecialchars($e->getMessage());
    $messages[] = 'Check your credentials in <code>includes/db.php</code> and ensure the database exists.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dream Drivers – Setup</title>
<style>
  body{font-family:system-ui,sans-serif;max-width:640px;margin:60px auto;padding:0 20px;background:#f5f7fb}
  h1{color:#007bff}
  .box{background:#fff;padding:30px;border-radius:10px;box-shadow:0 2px 12px rgba(0,0,0,.1)}
  .msg{padding:10px 0;border-bottom:1px solid #eee;line-height:1.6}
  code{background:#eef;padding:2px 6px;border-radius:3px}
  a{color:#007bff}
</style>
</head>
<body>
<div class="box">
  <h1>🚀 Dream Drivers – Setup</h1>
  <?php foreach ($messages as $msg): ?>
    <div class="msg"><?= $msg ?></div>
  <?php endforeach; ?>
</div>
</body>
</html>
