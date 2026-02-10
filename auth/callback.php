<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/auth0.php';

$auth0->exchange();
$user = $auth0->getUser();

if ($user) {
    header('Location: /fleetforge/dashboard/home.php');
    exit;
} else {
    echo "❌ Login failed";
}
