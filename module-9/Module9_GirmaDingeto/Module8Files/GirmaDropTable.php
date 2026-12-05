<?php
/*
 * Name: Girma Dingeto
 * Course: CSD440-300O Server-Side Scripting (2271-DD)
 * Date: November 28, 2026
 * Assignment: Module 8 - Drop Table
 * Purpose: Delete the StocksWatchlist table.
 *
 * References:
 * https://www.php.net/manual/en/book.mysqli.php
 * https://www.w3schools.com/mysql/mysql_drop_table.asp
 */
?>

<!DOCTYPE html>
<html>
<head>
    <title>Drop StocksWatchlist Table</title>
</head>
<body>

<h2>Drop StocksWatchlist Table</h2>

<?php

$servername = "127.0.0.1";
$username = "root";
$password = "";
$dbname = "baseball_01";
$port = 3307;

// Create database connection
$conn = new mysqli(
    $servername,
    $username,
    $password,
    $dbname,
    $port
);

// Verify connection
if ($conn->connect_error)
{
    die("Connection Failed: " . $conn->connect_error);
}

// Remove the table
$sql = "DROP TABLE IF EXISTS StocksWatchlist";

if ($conn->query($sql) === TRUE)
{
    echo "Table dropped successfully.";
}
else
{
    echo "Error dropping table: " . $conn->error;
}

// Close connection
$conn->close();

?>

</body>
</html>