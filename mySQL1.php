<?php
// Enable strict error reporting for better debugging
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "test_db";

try {
    // ERROR HANDLING
    $conn = new mysqli($servername, $username, $password, $dbname);
    $conn->set_charset("utf8mb4"); // Good practice for character encoding

} catch (mysqli_sql_exception $e) {
    // run if connection fails
    die("<h3 style='color:red'>Connection Failed: " . $e->getMessage() . "</h3>");
}

$message = "";

// INSERT NEW USER
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];

    // Prepare statement to prevent SQL Injection
    $stmt = $conn->prepare("INSERT INTO users (name, email) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $email);

    if ($stmt->execute()) {
        $message = "<div style='color:green'>User '$name' added successfully!</div>";
    } else {
        $message = "<div style='color:red'>Error adding user.</div>";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Database Exercise</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .form-container { border: 1px solid #ccc; padding: 15px; width: 300px; margin-bottom: 20px; background: #f9f9f9; }
        input { width: 90%; margin-bottom: 10px; padding: 5px; }
        table { border-collapse: collapse; width: 100%; max-width: 600px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>

    <h2>User Management</h2>
    
    <?php echo $message; ?>

    <div class="form-container">
        <h3>Add New User</h3>
        <form method="post">
            <label>Name:</label>
            <input type="text" name="name" required>
            <label>Email:</label>
            <input type="email" name="email" required>
            <button type="submit">Add User</button>
        </form>
    </div>

    <h3>Current Users</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
        </tr>
        <?php
        $sql = "SELECT id, name, email FROM users";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row["id"] . "</td>";
                echo "<td>" . $row["name"] . "</td>";
                echo "<td>" . $row["email"] . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='3'>No users found</td></tr>";
        }
        $conn->close();
        ?>
    </table>

</body>
</html>