<?php
declare(strict_types=1);

/** Basic string normalizers */
function str_or_null($v, int $max = 255): ?string {
  if (!isset($v)) return null;
  $v = trim((string)$v);
  if ($v === '') return null;
  return mb_substr($v, 0, $max);
}

function require_string(?string $v, string $field, int $max = 255): string {
  $v = $v !== null ? trim($v) : '';
  if ($v === '') {
    fail('VALIDATION_REQUIRED', "{$field} is required.");
  }
  if (mb_strlen($v) > $max) {
    fail('VALIDATION_LENGTH', "{$field} must be ≤ {$max} characters.");
  }
  return $v;
}

/** Common formats */
function validate_email(?string $email): bool {
  if ($email === null || $email === '') return true;
  return (bool)filter_var($email, FILTER_VALIDATE_EMAIL);
}

function validate_phone(?string $phone): bool {
  if ($phone === null || $phone === '') return true;
  $p = preg_replace('/[^\d\+\-\(\)\s]/', '', $phone);
  return (bool)preg_match('/^\+?[0-9\-\(\)\s]{7,20}$/', $p);
}

function validate_url(?string $url): bool {
  if ($url === null || $url === '') return true;
  return (bool)filter_var($url, FILTER_VALIDATE_URL);
}

function validate_postal(?string $postal): bool {
  if ($postal === null || $postal === '') return true;
  $postal = strtoupper(str_replace(' ', '', $postal));
  // CA (A1A1A1) or US (12345 or 12345-6789)
  return (bool)(
    preg_match('/^[A-Z]\d[A-Z]\d[A-Z]\d$/', $postal) ||    // Canada
    preg_match('/^\d{5}(-\d{4})?$/', $postal)              // USA
  );
}

function validate_decimal($v, float $min = 0.0, float $max = 9999999999.99, int $scale = 2): ?string {
  if (!isset($v) || $v === '') return null;
  if (!is_numeric($v)) return null;
  $f = (float)$v;
  if ($f < $min || $f > $max) return null;
  return number_format($f, $scale, '.', '');
}

/** Enum guard */
function enum_guard(?string $val, array $allowed, string $field): string {
  $val = strtolower(trim((string)$val));
  if (!in_array($val, $allowed, true)) {
    fail('VALIDATION_ENUM', "Invalid {$field}.");
  }
  return $val;
}

/** Array of tags from allowlist */
function validate_tags($tags, array $allowlist): array {
  if ($tags === null) return [];
  if (!is_array($tags)) fail('VALIDATION_TAGS', '`tags` must be an array of strings.');
  $tags = array_values(array_unique(array_map(
    static fn($t) => strtolower(trim((string)$t)),
    $tags
  )));
  foreach ($tags as $t) {
    if ($t === '' || !in_array($t, $allowlist, true)) {
      fail('VALIDATION_TAGS', "Unsupported tag: {$t}");
    }
    if (mb_strlen($t) > 50) {
      fail('VALIDATION_TAGS', 'Tag too long.');
    }
  }
  return $tags;
}
