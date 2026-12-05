<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MySQL Connection</title>
</head>
<body>

    <h1>Database Connection Test</h1>

    <?php

    $servername = "127.0.0.1";
    $username = "root";
    $password = "";
    $dbname = "baseball_01";
    $port = 3307;

    $conn = new mysqli(
        $servername,
        $username,
        $password,
        $dbname,
        $port
    );

    if ($conn->connect_error)
    {
        die("<p style='color:red;'>Connection Failed: "
            . $conn->connect_error .
            "</p>");
    }

    echo "<p style='color:green;'>
            Connected successfully to the database!
          </p>";

    ?>

</body>
</html>