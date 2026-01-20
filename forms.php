<!DOCTYPE html>
<html>
<body>

    <h2>User Registration</h2>
    
    <form method="POST" action="">
        Name: <input type="text" name="name"><br><br>
        Email: <input type="email" name="email"><br><br>
        <button type="submit">Submit</button>
    </form>

    <hr>

    <?php 
    if ($_SERVER["REQUEST_METHOD"] == "POST") { 

        // Capture the raw input
        $name = $_POST['name'];
        $email = $_POST['email'];

        // Validate
        if (empty($name) || empty($email)) {
            echo "<p style='color:red;'>Error: All fields are required!</p>";
        } 
        else {
            // Sanitize inputs for security
            $cleanName = htmlspecialchars($name); 
            $cleanEmail = htmlspecialchars($email); 

            echo "Name: $cleanName<br>Email: $cleanEmail<br>";

            // Save to a text file
            $dataToSave = "Name: $cleanName, Email: $cleanEmail\n";
 
            $file = 'users.txt';
            file_put_contents($file, $dataToSave, FILE_APPEND);

            echo "<p style='color:green;'>Data saved to $file</p>";
        }
    } 
    ?>

</body>
</html>