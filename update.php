
<?php

require_once 'connexion.php';

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $age = $_POST['age'];

    try {

        $stmt = $pdo->prepare(
            "UPDATE students
             SET name = :name, email = :email, age = :age
             WHERE id = :id"
        );

        $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':age' => $age,
            ':id' => $id
        ]);

        header("Location: index.php");
        exit;

    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }

}

// Display existing student information
if ($_SERVER["REQUEST_METHOD"] == "GET") {

    $id = $_GET['id'];

    try {

        $stmt = $pdo->prepare("SELECT * FROM students WHERE id = :id");
        $stmt->execute([':id' => $id]);

        $student = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$student) {
            die("Student not found.");
        }

    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Student</title>
</head>

<body>

    <h1>Update Student</h1>

    <form action="update.php" method="POST">

        <input type="hidden" name="id"
            value="<?php echo htmlspecialchars($student['id']); ?>">

        <input type="text" name="name"
            value="<?php echo htmlspecialchars($student['name']); ?>" required>

        <input type="email" name="email"
            value="<?php echo htmlspecialchars($student['email']); ?>" required>

        <input type="number" name="age"
            value="<?php echo htmlspecialchars($student['age']); ?>" required>

        <input type="submit" value="Update Student">

    </form>

</body>
</html>
