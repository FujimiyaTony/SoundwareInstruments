<?php
// db.php - helper functions built on top of connect.php
// Supports either mysqli ($mysqli) or PDO ($pdo). connect.php must be required.
require_once __DIR__ . '/connect.php';

/**
 * Verify username/password against `dangnhap` table.
 * Uses prepared statements to avoid SQL injection.
 * Returns true on success, false otherwise.
 */
function verify_user($username, $password)
{
    global $DB_DRIVER, $mysqli, $pdo;

    $table = 'dangnhap';
    $user_col = 'username';
    $pass_col = 'password';

    // mysqli path
    if (!empty($DB_DRIVER) && $DB_DRIVER === 'mysqli' && isset($mysqli)) {
        $sql = "SELECT 1 FROM {$table} WHERE {$user_col} = ? AND {$pass_col} = ? LIMIT 1";
        if ($stmt = $mysqli->prepare($sql)) {
            $stmt->bind_param('ss', $username, $password);
            $stmt->execute();
            $stmt->store_result();
            $found = $stmt->num_rows > 0;
            $stmt->close();
            return $found;
        }
        error_log('DB verify_user (mysqli) prepare failed: ' . $mysqli->error);
        return false;
    }

    // PDO path
    if (!empty($DB_DRIVER) && $DB_DRIVER === 'pdo' && isset($pdo)) {
        try {
            $sql = "SELECT 1 FROM {$table} WHERE {$user_col} = :u AND {$pass_col} = :p LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':u' => $username, ':p' => $password]);
            $row = $stmt->fetchColumn();
            return $row !== false;
        } catch (PDOException $e) {
            error_log('DB verify_user (pdo) error: ' . $e->getMessage());
            return false;
        }
    }

    error_log('DB verify_user: no DB connection available.');
    return false;
}

?>
