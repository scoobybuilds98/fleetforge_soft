<?php
declare(strict_types=1);

/**
 * Centralized PDO connection for FleetForge
 * - No hard-coded secrets (env-driven with safe fallbacks)
 * - Exceptions enabled, real prepared statements (no emulation)
 * - UTF8MB4 + deterministic time zone (default UTC; override via DB_TIMEZONE)
 * - Optional persistent connections (DB_PERSISTENT=1)
 * - Optional SSL (DB_SSL_CA path)
 *
 * Exposes a global $pdo and a get_pdo() singleton for convenience.
 */

if (!function_exists('ff_env')) {
  function ff_env(string $key, ?string $default = null): ?string {
    $v = getenv($key);
    return ($v === false || $v === '') ? $default : $v;
  }
}

if (!function_exists('ff_env_bool')) {
  function ff_env_bool(string $key, bool $default = false): bool {
    $v = getenv($key);
    if ($v === false || $v === '') return $default;
    $v = strtolower(trim($v));
    return in_array($v, ['1','true','yes','on'], true);
  }
}

function get_pdo(): PDO {
  static $pdo = null;
  if ($pdo instanceof PDO) {
    return $pdo;
  }

  // ---- Config (env first, sensible fallbacks) ----
  $host     = ff_env('DB_HOST', '127.0.0.1');
  $port     = ff_env('DB_PORT', '3306');
  $db       = ff_env('DB_NAME', 'fleetforge');
  $user     = ff_env('DB_USER', 'fleetforge_user');
  $pass     = ff_env('DB_PASS', '');
  $charset  = ff_env('DB_CHARSET', 'utf8mb4');
  $tz       = ff_env('DB_TIMEZONE', '+00:00'); // set to 'America/Vancouver' if desired
  $persist  = ff_env_bool('DB_PERSISTENT', false);
  $emulate  = ff_env_bool('DB_EMULATE_PREPARES', false); // keep false in production
  $ssl_ca   = ff_env('DB_SSL_CA'); // e.g., /etc/ssl/certs/rds-ca-2019-root.pem

  $dsn = "mysql:host={$host};port={$port};dbname={$db};charset={$charset}";

  $options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => $emulate,
    PDO::ATTR_PERSISTENT         => $persist,
  ];

  // Disable multi-statements if available (hardens against stacked queries)
  if (defined('PDO::MYSQL_ATTR_MULTI_STATEMENTS')) {
    $options[PDO::MYSQL_ATTR_MULTI_STATEMENTS] = false;
  }

  // Optional SSL
  if ($ssl_ca) {
    if (defined('PDO::MYSQL_ATTR_SSL_CA')) {
      $options[PDO::MYSQL_ATTR_SSL_CA] = $ssl_ca;
    }
    // You can also add: PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => false (if needed)
  }

  try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    // Session-level safety/determinism
    $pdo->exec("SET NAMES {$charset} COLLATE utf8mb4_general_ci");
    $pdo->exec("SET time_zone = " . $pdo->quote($tz));
    // If you want strict mode later: $pdo->exec(\"SET SESSION sql_mode='STRICT_TRANS_TABLES,NO_ZERO_DATE,NO_ZERO_IN_DATE'\");

    return $pdo;
  } catch (Throwable $e) {
    // Do not echo credentials; throw to let API/page handler decide how to render the error.
    throw new RuntimeException('DB_CONNECTION_FAILED: ' . $e->getMessage(), 0, $e);
  }
}

// Maintain backward compatibility: expose global $pdo
$pdo = get_pdo();
