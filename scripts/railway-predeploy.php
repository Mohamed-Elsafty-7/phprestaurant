<?php
declare(strict_types=1);

/**
 * Safe, one-time Railway database bootstrap.
 *
 * Run with: php scripts/railway-predeploy.php
 * This script imports food_recipes.sql only when neither project table exists.
 * It deliberately refuses to overwrite or repair a partially initialized database.
 */

function fail(string $message, int $status = 1): never
{
    fwrite(STDERR, "[Food & Recipes bootstrap] ERROR: {$message}" . PHP_EOL);
    exit($status);
}

function splitSqlStatements(string $sql): array
{
    // Remove full-line SQL comments; the project dump uses these only outside values.
    $lines = preg_split('/\R/', $sql) ?: [];
    $lines = array_values(array_filter(
        $lines,
        static fn (string $line): bool => !preg_match('/^\s*--/', $line)
    ));
    $sql = implode("\n", $lines);

    $statements = [];
    $buffer = '';
    $quote = null;
    $length = strlen($sql);

    for ($i = 0; $i < $length; $i++) {
        $character = $sql[$i];

        if ($quote !== null) {
            $buffer .= $character;

            if ($character === '\\' && $i + 1 < $length) {
                $buffer .= $sql[++$i];
                continue;
            }

            if ($character === $quote) {
                // SQL escapes a quote by doubling it (for example, 'can''t').
                if ($i + 1 < $length && $sql[$i + 1] === $quote) {
                    $buffer .= $sql[++$i];
                } else {
                    $quote = null;
                }
            }
            continue;
        }

        if ($character === "'" || $character === '"' || $character === '`') {
            $quote = $character;
            $buffer .= $character;
            continue;
        }

        if ($character === ';') {
            $statement = trim($buffer);
            if ($statement !== '') {
                $statements[] = $statement;
            }
            $buffer = '';
            continue;
        }

        $buffer .= $character;
    }

    $lastStatement = trim($buffer);
    if ($lastStatement !== '') {
        $statements[] = $lastStatement;
    }

    return $statements;
}

$host = trim((string) (getenv('DB_HOST') ?: ''));
$port = (int) (getenv('DB_PORT') ?: '3306');
$database = trim((string) (getenv('DB_NAME') ?: 'food_recipes'));
$username = (string) (getenv('DB_USER') ?: 'root');
$password = (string) (getenv('DB_PASS') ?: '');

if ($host === '') {
    fail('DB_HOST is not set.');
}
if ($port < 1 || $port > 65535) {
    fail('DB_PORT must be between 1 and 65535.');
}
if (!preg_match('/^[A-Za-z0-9_]+$/', $database)) {
    fail('DB_NAME may contain only letters, numbers, and underscores.');
}
if (!in_array('mysql', PDO::getAvailableDrivers(), true)) {
    fail('The PHP PDO MySQL driver (pdo_mysql) is not installed in this deployment.');
}

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
    PDO::ATTR_TIMEOUT => 10,
];

try {
    $server = new PDO(
        "mysql:host={$host};port={$port};charset=utf8mb4",
        $username,
        $password,
        $options
    );

    $quotedDatabase = "`{$database}`";
    $server->exec(
        "CREATE DATABASE IF NOT EXISTS {$quotedDatabase} CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
    );

    $pdo = new PDO(
        "mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4",
        $username,
        $password,
        $options
    );

    $checkTables = static function (PDO $connection, string $schema): int {
        $statement = $connection->prepare(
            "SELECT COUNT(*) FROM information_schema.tables
             WHERE table_schema = :schema AND table_name IN ('categories', 'posts')"
        );
        $statement->execute(['schema' => $schema]);
        return (int) $statement->fetchColumn();
    };

    $existingTables = $checkTables($pdo, $database);

    if ($existingTables === 2) {
        fwrite(STDOUT, "[Food & Recipes bootstrap] Database already initialized; no data was changed." . PHP_EOL);
        exit(0);
    }

    if ($existingTables === 1) {
        fail(
            'Only one of the expected tables (categories, posts) exists. Refusing to run the destructive SQL dump. ' .
            'Inspect the database and restore the missing table manually.'
        );
    }

    $sqlFile = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'food_recipes.sql';
    if (!is_file($sqlFile) || !is_readable($sqlFile)) {
        fail("SQL file not found or not readable: {$sqlFile}");
    }

    $sql = file_get_contents($sqlFile);
    if ($sql === false || trim($sql) === '') {
        fail('The SQL file is empty or could not be read.');
    }

    foreach (splitSqlStatements($sql) as $statement) {
        // The target database has already been created and selected above.
        if (preg_match('/^\s*(CREATE\s+DATABASE|USE)\b/i', $statement)) {
            continue;
        }
        $pdo->exec($statement);
    }

    if ($checkTables($pdo, $database) !== 2) {
        fail('The SQL file ran, but both expected tables were not found afterwards.');
    }

    fwrite(STDOUT, "[Food & Recipes bootstrap] Imported food_recipes.sql into '{$database}' successfully." . PHP_EOL);
} catch (Throwable $exception) {
    fail($exception->getMessage());
}
