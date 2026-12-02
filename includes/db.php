<?php
/**
 * Өгөгдлийн сантай ажиллах жижиг туслах функцууд (PDO).
 * Бүх асуулга "prepared statement"-ээр явдаг тул SQL injection-оос хамгаалагдсан.
 */

function db(): PDO
{
    static $pdo = null;
    if ($pdo) return $pdo;

    $opts = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    if (DB_DRIVER === 'mysql') {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $opts);
    } else {
        $dir = dirname(DB_SQLITE_PATH);
        if (!is_dir($dir)) @mkdir($dir, 0755, true);
        $pdo = new PDO('sqlite:' . DB_SQLITE_PATH, null, null, $opts);
        $pdo->exec('PRAGMA foreign_keys = ON');
        $pdo->exec('PRAGMA journal_mode = WAL');
    }
    return $pdo;
}

/** Асуулга ажиллуулж statement буцаана */
function q(string $sql, array $params = []): PDOStatement
{
    $st = db()->prepare($sql);
    $st->execute($params);
    return $st;
}

/** Олон мөр */
function rows(string $sql, array $params = []): array
{
    return q($sql, $params)->fetchAll();
}

/** Нэг мөр (эсвэл null) */
function row(string $sql, array $params = []): ?array
{
    $r = q($sql, $params)->fetch();
    return $r === false ? null : $r;
}

/** Нэг утга */
function val(string $sql, array $params = [])
{
    $v = q($sql, $params)->fetchColumn();
    return $v === false ? null : $v;
}

/** Хүснэгтэд мөр нэмээд шинэ ID буцаана */
function insert(string $table, array $data): int
{
    $cols = array_keys($data);
    $sql = "INSERT INTO $table (" . implode(',', $cols) . ') VALUES (' .
        implode(',', array_map(fn($c) => ':' . $c, $cols)) . ')';
    q($sql, $data);
    return (int) db()->lastInsertId();
}

/** ID-аар мөр шинэчлэх */
function update(string $table, array $data, int $id): void
{
    $set = implode(',', array_map(fn($c) => "$c = :$c", array_keys($data)));
    $data['__id'] = $id;
    q("UPDATE $table SET $set WHERE id = :__id", $data);
}

/** ID-аар мөр устгах */
function delete_row(string $table, int $id): void
{
    q("DELETE FROM $table WHERE id = ?", [$id]);
}

/** Хүснэгтүүд үүссэн эсэх */
function db_installed(): bool
{
    try {
        val('SELECT COUNT(*) FROM admins');
        return true;
    } catch (Throwable $e) {
        return false;
    }
}
