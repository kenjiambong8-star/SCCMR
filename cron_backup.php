<?php
if (PHP_SAPI !== 'cli') {
    exit('This script runs only from the command line.');
}
require __DIR__ . '/config/db.php';
require __DIR__ . '/includes/backup.php';

$db    = backup_database($pdo);
$files = backup_files();

$pdo->prepare('INSERT INTO audit_logs (username, action, details) VALUES (?, ?, ?)')
    ->execute(['system', 'BACKUP_SCHEDULED', $db . ', ' . $files]);

foreach (backup_list() as $b) {
    if ($b['time'] < time() - 30 * 86400) {
        unlink(backup_dir() . '/' . $b['name']);
    }
}
echo date('c') . " created $db and $files\n";