<?php
// Simple PHP CRUD by Jonathan
session_start();

$host = 'localhost';
$dbname = 'db_products_sample';
$username = 'admin';
$password = 'admin2023';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
}

function setMessage($type, $message)
{
    $_SESSION['message'] = [
        'type' => $type,
        'text' => $message
    ];
}

function showMessage()
{
    if (isset($_SESSION['message'])) {
        $type = htmlspecialchars($_SESSION['message']['type']);
        $text = htmlspecialchars($_SESSION['message']['text']);

        echo "
            <div class='alert alert-$type alert-dismissible fade show' role='alert'>
                $text
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
            </div>
        ";

        unset($_SESSION['message']);
    }
}
