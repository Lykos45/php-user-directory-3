<?php
// register.php - entry point for creating a new user

require_once __DIR__ . '/controllers/UserController.php';

$controller = new UserController();
$controller->register();
