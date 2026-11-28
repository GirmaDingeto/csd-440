<?php
/*
 * Name: Girma Dingeto
 * Course: CSD440-300O Server-Side Scripting (2271-DD)
 * Date: November 28, 2026
 * Assignment: Module 8 - Create Table
 * Purpose: Create the StocksWatchlist table in the baseball_01 database.
 *
 * References:
 *  https://www.php.net/manual/en/book.mysqli.php
 *  https://www.w3schools.com/php/php_mysql_create_table.asp
 */
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create StocksWatchlist Table</title>
</head>
<body>

<h2>Create StocksWatchlist Table</h2>

<?php

// Database credentials
$servername = "localhost";
$username = "student1";
$password = "pass";
$dbname = "baseball_01";


// Create database connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Verify connection
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

// SQL statement
$sql = "CREATE TABLE StocksWatchlist (
        StockID INT AUTO_INCREMENT PRIMARY KEY,
        CompanyName VARCHAR(50) NOT NULL,
        TickerSymbol VARCHAR(10) NOT NULL,
        MarketSector VARCHAR(40),
        CurrentPrice DECIMAL(10,2),
        PurchasePrice DECIMAL(10,2),
        SharesOwned INT,
        DividendYield DECIMAL(5,2),
        RiskLevel VARCHAR(15),
        DateAdded DATE
)";

if ($conn->query($sql) === TRUE) {
    echo "Table created successfully.";
} else {
    echo "Error creating table: " . $conn->error;
}

$conn->close();

?>

</body>
</html>