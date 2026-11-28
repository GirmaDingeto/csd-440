<?php
/*
 * Name: Girma Dingeto
 * Course: CSD440-300O Server-Side Scripting (2271-DD)
 * Date: November 28, 2026
 * Assignment: Module 8 - Query Table
 * Purpose: Display all records from StocksWatchlist.
 *
 * References:
 * https://www.php.net/manual/en/mysqli-result.fetch-assoc.php
 *  https://www.w3schools.com/php/php_mysql_select.asp
 */
?>

<!DOCTYPE html>
<html>
<head>
    <title>Query StocksWatchlist</title>
</head>
<body>

<h2>Stocks Watchlist</h2>

<?php

$servername = "localhost";
$username = "student1";
$password = "pass";
$dbname = "baseball_01";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

// Query records
$sql = "SELECT * FROM StocksWatchlist";
$result = $conn->query($sql);

if ($result->num_rows > 0) {

    echo "<table border='1' cellpadding='5'>";

    echo "<tr>
            <th>ID</th>
            <th>Company</th>
            <th>Ticker</th>
            <th>Sector</th>
            <th>Current Price</th>
            <th>Purchase Price</th>
            <th>Shares Owned</th>
            <th>Dividend Yield</th>
            <th>Risk Level</th>
            <th>Date Added</th>
          </tr>";

    while($row = $result->fetch_assoc()) {

        echo "<tr>";

        echo "<td>" . $row['StockID'] . "</td>";
        echo "<td>" . $row['CompanyName'] . "</td>";
        echo "<td>" . $row['TickerSymbol'] . "</td>";
        echo "<td>" . $row['MarketSector'] . "</td>";
        echo "<td>$" . $row['CurrentPrice'] . "</td>";
        echo "<td>$" . $row['PurchasePrice'] . "</td>";
        echo "<td>" . $row['SharesOwned'] . "</td>";
        echo "<td>" . $row['DividendYield'] . "%</td>";
        echo "<td>" . $row['RiskLevel'] . "</td>";
        echo "<td>" . $row['DateAdded'] . "</td>";

        echo "</tr>";
    }

    echo "</table>";

} else {
    echo "No records found.";
}

$conn->close();

?>

</body>
</html>