<?php
try{
    $pdo = new PDO('mysql:host=localhost;dbname=tempp', 'root', '');  # Change database name to access
    $output = "Database connection successful!";
    $jokes = $pdo->query('SELECT joketext, jokedate, image FROM joke');

} catch (PDOException $e) {
    $output = "Database connection failed: " . $e->getMessage();
}
include './templates/output.html.php';
?>