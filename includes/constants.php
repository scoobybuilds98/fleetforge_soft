<?php
declare(strict_types=1);

// Customer tag allowlist (controlled set)
const CUSTOMER_ALLOWED_TAGS = [
  'vip','preferred','owner-operator','fleet',
  'net-30','net-45','net-60','cod',
  'tax-exempt','high-risk','watchlist','credit-hold','delinquent'
];

// Upload constraints
const CUSTOMER_DOC_ALLOWED_MIME = ['application/pdf'];
const UPLOAD_MAX_BYTES = 10 * 1024 * 1024; // 10 MB

// Pagination defaults (APIs can override)
const PAGINATION_DEFAULT_LIMIT = 25;
const PAGINATION_MAX_LIMIT = 200;
