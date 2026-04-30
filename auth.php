<?php
// Simple PHP CRUD by Jonathan
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    setMessage('warning', 'Please login first.');
    header('Location: login.php');
    exit;
}
