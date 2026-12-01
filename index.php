
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management</title>
</head>

<body>

    <h1>Student Management</h1>

    <h3>Add new student</h3>

    <form action="insert.php" method="POST">
        <input type="text" name="name" placeholder="Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="number" name="age" placeholder="Age" required>
        <input type="submit" value="Add Student">
    </form>

    <br><br>

    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Age</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

            <?php
            require_once 'studentsList.php';

            try {
                foreach($students as $student){
                    echo "<tr>";

                    echo "<td>" . htmlspecialchars($student['id']) . "</td>";
                    echo "<td>" . htmlspecialchars($student['name']) . "</td>";
                    echo "<td>" . htmlspecialchars($student['email']) . "</td>";
                    echo "<td>" . htmlspecialchars($student['age']) . "</td>";

                    echo "<td>";

                    // Update
                    echo "<form method='GET' action='update.php' style='display:inline;'>";
                    echo "<input type='hidden' name='id' value='" . htmlspecialchars($student['id']) . "'>";
                    echo "<input type='submit' value='Update'>";
                    echo "</form>";

                    // Delete
                    echo "<form method='POST' action='delete.php' style='display:inline;'>";
                    echo "<input type='hidden' name='id' value='" . htmlspecialchars($student['id']) . "'>";
                    echo "<input type='submit' onclick='return confirm(\"Are you sure you want to delete this record?\")' value='Delete'>";
                    echo "</form>";

                    echo "</td>";

                    echo "</tr>";
                }

            } catch (PDOException $e) {
                die("Error: " . $e->getMessage());
            }
            ?>

        </tbody>
    </table>

</body>
</html>
