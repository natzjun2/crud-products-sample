<?php
// Simple PHP CRUD by Jonathan
require_once 'config.php';

session_unset();
session_destroy();

session_start();
setMessage('success', 'You have been logged out successfully.');

header('Location: login.php');
exit;
