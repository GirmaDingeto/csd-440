<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Connection Test</title>
</head>
<body>

    <h1>MySQL Database Connection</h1>

    <?php

    $serverName = "127.0.0.1";
    $userName = "root";
    $password = "";
    $databaseName = "baseball_01";
    $port = 3307;

    $conn = new mysqli(
        $serverName,
        $userName,
        $password,
        $databaseName,
        $port
    );

    if ($conn->connect_error)
    {
        die("<p style='color:red;'>Connection Failed: "
            . $conn->connect_error .
            "</p>");
    }

    echo "<p style='color:green;'>Connected successfully to database <strong>$databaseName</strong>.</p>";

    ?>

</body>
</html>