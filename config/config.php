<?php

$host = 'localhost';
$dbname = 'sandboxdb';
$username = 'root';
$password = '';

// headers for JSON response
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); //allow any url to connect
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

// create database connection
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password); // connect ka sa db
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed: ' . $e->getMessage()]); // error msg
    exit();
}