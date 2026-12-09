<?php

// Copy this file to components/connect.php and fill in your own database credentials.
$dsn = "mysql:host=localhost;dbname=your_database_name;charset=utf8mb4";

try {

    $conn = new PDO(
        $dsn,
        'your_db_username',
        'your_db_password'
    );

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    die("Database connection failed.");

}
