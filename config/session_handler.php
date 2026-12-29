<?php

/**
 * Session handler berbasis database untuk deployment serverless (Vercel).
 * File ini memakai sintaks PHP 8 dan hanya di-load ketika driver session "db".
 */

declare(strict_types=1);

if (isset($_SERVER['SCRIPT_FILENAME']) && basename((string) $_SERVER['SCRIPT_FILENAME']) === basename(__FILE__)) {
    http_response_code(403);
    exit('Akses langsung ke file konfigurasi tidak diizinkan.');
}

function session_pdo(): PDO
{
    static $koneksiSession = null;

    if ($koneksiSession instanceof PDO) {
        return $koneksiSession;
    }

    require_once __DIR__ . '/koneksi.php';

    $koneksiSession = koneksi_pdo();

    $koneksiSession->exec(
        'CREATE TABLE IF NOT EXISTS `sessions` (
            `id` VARCHAR(128) NOT NULL,
            `data` MEDIUMBLOB NOT NULL,
            `last_activity` INT UNSIGNED NOT NULL,
            PRIMARY KEY (`id`),
            KEY `idx_sessions_last_activity` (`last_activity`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
    );

    return $koneksiSession;
}

final class DbSessionHandler implements SessionHandlerInterface, SessionUpdateTimestampHandlerInterface
{
    public function __construct(private PDO $pdo)
    {
    }

    public function open(string $path, string $name): bool
    {
        return true;
    }

    public function close(): bool
    {
        return true;
    }

    public function read(string $id): string|false
    {
        $stmt = $this->pdo->prepare(
            'SELECT `data` FROM `sessions` WHERE `id` = :id AND `last_activity` >= :expire LIMIT 1'
        );
        $stmt->execute([
            ':id' => $id,
            ':expire' => time() - (int) ini_get('session.gc_maxlifetime'),
        ]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row === false ? '' : (string) $row['data'];
    }

    public function write(string $id, string $data): bool
    {
        $stmt = $this->pdo->prepare(
            'REPLACE INTO `sessions` (`id`, `data`, `last_activity`) VALUES (:id, :data, :last_activity)'
        );

        return $stmt->execute([
            ':id' => $id,
            ':data' => $data,
            ':last_activity' => time(),
        ]);
    }

    public function destroy(string $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM `sessions` WHERE `id` = :id');

        return $stmt->execute([':id' => $id]);
    }

    public function gc(int $max_lifetime): int|false
    {
        $stmt = $this->pdo->prepare('DELETE FROM `sessions` WHERE `last_activity` < :expire');
        $stmt->execute([':expire' => time() - $max_lifetime]);

        return $stmt->rowCount();
    }

    public function validateId(string $id): bool
    {
        $stmt = $this->pdo->prepare(
            'SELECT 1 FROM `sessions` WHERE `id` = :id AND `last_activity` >= :expire LIMIT 1'
        );
        $stmt->execute([
            ':id' => $id,
            ':expire' => time() - (int) ini_get('session.gc_maxlifetime'),
        ]);

        return $stmt->fetchColumn() !== false;
    }

    public function updateTimestamp(string $id, string $data): bool
    {
        $stmt = $this->pdo->prepare('UPDATE `sessions` SET `last_activity` = :last_activity WHERE `id` = :id');

        return $stmt->execute([
            ':id' => $id,
            ':last_activity' => time(),
        ]);
    }
}
