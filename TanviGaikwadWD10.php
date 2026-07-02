<!-- Write a PHP program to accept form input and display it using the POST method.-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>POST Method Form</title>
</head>
<body>

    <?php
    // Check if the form was submitted using the POST method
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Collect value of 'name' input field
        $name = $_POST['name'] ?? 'N/A';
        // Collect value of 'email' input field
        $email = $_POST['email'] ?? 'N/A';

        // Display the received data
        echo "<h2>Form Input Received:</h2>";
        echo "<p><strong>Name:</strong> " . htmlspecialchars($name) . "</p>";
        echo "<p><strong>Email:</strong> " . htmlspecialchars($email) . "</p>";
    } else {
        // Display the form if it hasn't been submitted yet
    ?>

    <h2>Enter Your Information</h2>
    <!-- The form action points to the same file.
         The method="POST" attribute is crucial for using the POST method. -->
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" required><br><br>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required><br><br>

        <input type="submit" value="Submit">
    </form>

    <?php
    }
    ?>

</body>
</html>
