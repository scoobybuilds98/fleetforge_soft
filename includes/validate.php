<?php

function validateNotEmpty($value, $field) {
    if (trim($value) === '') {
        throw new Exception("$field is required.");
    }
}

function validateAlphaNum($value, $field) {
    if (!preg_match('/^[A-Za-z0-9\s\-]+$/', $value) || preg_match('/^\d+$/', $value)) {
        throw new Exception("$field must be alphanumeric (not numbers only).");
    }
}

function validateEmail($value, $field) {
    if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
        throw new Exception("Invalid $field address.");
    }
}

function validatePhone($value, $field) {
    if (!preg_match('/^\+?[0-9\s\-]{7,20}$/', $value)) {
        throw new Exception("Invalid $field.");
    }
}
