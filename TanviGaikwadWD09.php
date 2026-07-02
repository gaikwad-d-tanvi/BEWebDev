
<!-- Design a PHP script to display "Welcome" message and current date & time-->
<!DOCTYPE html>
<html>
<head>
    <title>Welcome Page</title>
</head>
<body>

    <?php
    // Set the default timezone to avoid potential warnings and ensure the correct time
    date_default_timezone_set('Asia/Kolkata'); // Example: Change to your desired timezone, e.g., 'America/New_York'

    // Display a welcome message using the echo statement
    echo "<h1>Welcome to the Website!</h1>";

    // Display the current date and time
    // The format string 'l, F j, Y H:i:s' outputs something like "Tuesday, March 14, 2023 15:30:45"
    $currentDateTime = date('l, F j, Y H:i:s');
    echo "<p>The current date and time is: <strong>" . $currentDateTime . "</strong></p>";
    ?>

</body>
</html>
