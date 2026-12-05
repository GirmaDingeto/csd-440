<?php
/*
 * Name: Girma Dingeto
 * Course: CSD440-300O Server-Side Scripting (2271-DD)
 * Date: November 28, 2026
 * Assignment: Module 8 - Populate Table
 * Purpose: Insert stock records into StocksWatchlist.
 *
 * References:
 * https://www.php.net/manual/en/mysqli.query.php
 * https://www.w3schools.com/php/php_mysql_insert.asp
 */
?>

<!DOCTYPE html>
<html>
<head>
    <title>Populate StocksWatchlist Table</title>
</head>
<body>

<h2>Populate StocksWatchlist Table</h2>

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

// Insert sample records
$sql = "INSERT INTO StocksWatchlist
(
    CompanyName,
    TickerSymbol,
    MarketSector,
    CurrentPrice,
    PurchasePrice,
    SharesOwned,
    DividendYield,
    RiskLevel,
    DateAdded
)
VALUES
('Microsoft', 'MSFT', 'Technology', 485.50, 430.00, 50, 0.80, 'Low', '2026-11-01'),
('Apple', 'AAPL', 'Technology', 265.12, 245.00, 40, 0.55, 'Low', '2026-11-02'),
('NVIDIA', 'NVDA', 'Technology', 190.45, 160.75, 30, 0.10, 'Medium', '2026-11-03'),
('Tesla', 'TSLA', 'Automotive', 345.75, 300.00, 25, 0.00, 'High', '2026-11-04'),
('Amazon', 'AMZN', 'Consumer Services', 245.20, 220.10, 35, 0.00, 'Medium', '2026-11-05')
";

if ($conn->query($sql) === TRUE)
{
    echo "Records inserted successfully.";
}
else
{
    echo "Error inserting records: " . $conn->error;
}

// Close connection
$conn->close();

?>

</body>
</html>