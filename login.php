<?php
// DATABASE CONNECTION
$conn = new mysqli("localhost", "root", "", "user_auth");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $action = $_POST['action'];

    if ($action == "register") {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (username, password) VALUES ('$username', '$hashed_password')";
        
        if ($conn->query($sql) === TRUE) {
            $message = "Registration successful! You can now login.";
        } else {
            $message = "Error: Username might already be taken.";
        }

    } elseif ($action == "login") {
        $sql = "SELECT * FROM users WHERE username='$username'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            // Verify typed password against the stored hash
            if (password_verify($password, $row['password'])) {
                $message = "Login Successful! Welcome, " . $username;
            } else {
                $message = "Invalid Password.";
            }
        } else {
            $message = "Username not found.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Auth System</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .box { border: 1px solid #ccc; padding: 15px; width: 300px; margin-bottom: 20px; }
        input { width: 90%; margin-bottom: 10px; padding: 5px; }
        button { width: 100%; padding: 5px; cursor: pointer; }
    </style>
</head>
<body>

    <h2>User Auth</h2>
    
    <?php if ($message != "") echo "<p style='color:blue'><b>$message</b></p>"; ?>

    <div class="box">
        <h3>Register</h3>
        <form method="post">
            <input type="hidden" name="action" value="register">
            <input type="text" name="username" placeholder="Username" required><br>
            <input type="password" name="password" placeholder="Password" required><br>
            <button type="submit">Create Account</button>
        </form>
    </div>

    <div class="box">
        <h3>Login</h3>
        <form method="post">
            <input type="hidden" name="action" value="login">
            <input type="text" name="username" placeholder="Username" required><br>
            <input type="password" name="password" placeholder="Password" required><br>
            <button type="submit">Login</button>
        </form>
    </div>

</body>
</html>