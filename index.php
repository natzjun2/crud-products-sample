<?php
// Simple PHP CRUD by Jonathan
require_once 'config.php';

if (isset($_SESSION['user_id'])) {
    header('Location: products.php');
    exit;
}

header('Location: login.php');
exit;
