<?php
function tryConn(string $dsn, string $user, string $pass): void
{
    echo "Testing: $dsn\n";
    try {
        $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        echo "  -> CONNECTED\n";
    } catch (Throwable $e) {
        echo "  -> ERROR: " . $e->getMessage() . "\n";
    }
}

// Test with database specified (same name used by your project)
tryConn('mysql:host=127.0.0.1;port=3306;dbname=db_descansa_ya;charset=utf8mb4', 'root', 'root');
tryConn('mysql:host=localhost;port=3306;dbname=db_descansa_ya;charset=utf8mb4', 'root', 'root');

// Test connecting without specifying a database (useful for creating DB)
tryConn('mysql:host=127.0.0.1;port=3306;charset=utf8mb4', 'root', 'root');
tryConn('mysql:host=localhost;port=3306;charset=utf8mb4', 'root', 'root');

echo "Done.\n";
