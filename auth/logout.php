<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/auth0.php';

$auth0->logout();
header('Location: /fleetforge/');
exit;
