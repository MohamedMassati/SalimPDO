<?php
require_once 'connexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $age = $_POST["age"];

    try {
        $stmt = $pdo->prepare("INSERT INTO students (name, email, age) VALUES (:name, :email, :age)");
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':age', $age);
        $stmt->execute();

        echo "New record created successfully";

        header("Location: index.php");
        exit;
        
    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
}

?>