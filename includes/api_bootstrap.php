<?php
declare(strict_types=1);

/**
 * API bootstrap:
 * - JSON content-type
 * - Global error & exception handling → consistent JSON
 * - Helpers: ok(), created(), fail(), api_json(), read_json(), require_method(), get_paging()
 * - Pulls in PDO from /includes/db.php
 */

header('Content-Type: application/json; charset=utf-8');

require_once($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/db.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/constants.php');

// Optional CORS (keep off by default; enable if you serve JS from another origin)
// header('Access-Control-Allow-Origin: https://your-admin.example');
// header('Vary: Origin');

set_error_handler(function (int $severity, string $message, string $file, int $line): void {
  if (!(error_reporting() & $severity)) return;
  throw new ErrorException($message, 0, $severity, $file, $line);
});

set_exception_handler(function (Throwable $e): void {
  $status = 500;
  $payload = [
    'success' => false,
    'error'   => 'UNHANDLED_EXCEPTION',
    'message' => $e->getMessage(),
  ];
  http_response_code($status);
  echo json_encode($payload);
  exit;
});

function api_json(int $status, array $payload): void {
  http_response_code($status);
  echo json_encode($payload);
  exit;
}

function ok(array $data = [], int $status = 200): void {
  api_json($status, ['success' => true, 'data' => $data]);
}

function created(array $data = []): void {
  ok($data, 201);
}

function fail(string $code, string $message = '', int $status = 422): void {
  $payload = ['success' => false, 'error' => $code];
  if ($message !== '') $payload['message'] = $message;
  api_json($status, $payload);
}

/**
 * Strict JSON body reader using JSON_THROW_ON_ERROR.
 * Returns array; empty body → empty array.
 */
function read_json(): array {
  $raw = file_get_contents('php://input');
  if ($raw === false || $raw === '') return [];
  try {
    /** @var array */
    $data = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
    return is_array($data) ? $data : [];
  } catch (Throwable $e) {
    fail('VALIDATION_JSON', 'Malformed JSON: '.$e->getMessage(), 400);
  }
}

/** Require HTTP method(s) */
function require_method(string ...$allowed): void {
  $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
  if (!in_array($method, $allowed, true)) {
    api_json(405, ['success' => false, 'error' => 'METHOD_NOT_ALLOWED']);
  }
}

/**
 * Paging helper:
 *  - Sanitizes limit/page/sort/dir
 *  - Caps limit to PAGINATION_MAX_LIMIT
 */
function get_paging(array $input): array {
  $limit = isset($input['limit']) ? (int)$input['limit'] : PAGINATION_DEFAULT_LIMIT;
  $limit = max(1, min(PAGINATION_MAX_LIMIT, $limit));

  $page = isset($input['page']) ? (int)$input['page'] : 1;
  $page = max(1, $page);

  $offset = ($page - 1) * $limit;

  $sort = isset($input['sort']) ? preg_replace('/[^a-zA-Z0-9_]/', '', (string)$input['sort']) : 'created_at';
  $dir  = strtolower((string)($input['dir'] ?? 'desc'));
  $dir  = in_array($dir, ['asc','desc'], true) ? $dir : 'desc';

  return compact('limit','page','offset','sort','dir');
}
