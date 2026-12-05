<?php
/****************************************************************************
 * Name: Girma Dingeto
 * Course: CSD440-300O Server-Side Scripting
 * Assignment: Module 9 - Query Page
 * Date: December 2026
 *
 * Purpose:
 * Search stock records from the stockswatchlist table using a
 * company name entered by the user.
 *
 * References:
 * https://www.php.net/manual/en/book.mysqli.php
 * https://www.php.net/manual/en/mysqli.quickstart.prepared-statements.php
 * https://www.w3schools.com/php/php_mysql_select.asp
 ****************************************************************************/

include("GirmaConnection.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Girma Query Page</title>

<style>

body
{
    font-family: Arial, Helvetica, sans-serif;
    background-color: #f4f6f9;
    margin: 0;
    padding: 20px;
}

.container
{
    max-width: 1400px;
    margin: auto;
    background-color: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0px 0px 15px rgba(0,0,0,0.15);
}

h1
{
    text-align: center;
    color: navy;
}

.description
{
    text-align: center;
    color: #555;
    margin-bottom: 25px;
}

.searchForm
{
    text-align: center;
    margin-bottom: 25px;
}

.searchForm label
{
    font-size: 18px;
    font-weight: bold;
}

.searchForm input[type="text"]
{
    width: 320px;
    padding: 10px;
    border: 1px solid #999;
    border-radius: 5px;
}

.searchForm input[type="submit"]
{
    padding: 10px 20px;
    background-color: navy;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.searchForm input[type="submit"]:hover
{
    background-color: green;
}

.tableContainer
{
    overflow-x: auto;
}

table
{
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th
{
    background-color: navy;
    color: white;
    padding: 12px;
    border: 1px solid #ddd;
}

td
{
    padding: 10px;
    border: 1px solid #ddd;
    text-align: center;
}

tr:nth-child(even)
{
    background-color: #f8f8f8;
}

tr:hover
{
    background-color: #eaf4ff;
}

.error
{
    color: red;
    text-align: center;
    font-weight: bold;
}

.footerLink
{
    text-align: center;
    margin-top: 25px;
}

.footerLink a
{
    text-decoration: none;
    background-color: navy;
    color: white;
    padding: 12px 20px;
    border-radius: 5px;
}

.footerLink a:hover
{
    background-color: green;
}

</style>

</head>

<body>

<div class="container">

<h1>Search StocksWatchlist</h1>

<p class="description">
Search for stock information by entering a company name.
</p>

<div class="searchForm">

<form method="post">

<label for="companyName">
Enter Company Name:
</label>

<br><br>

<input
    type="text"
    id="companyName"
    name="companyName"
    placeholder="Example: Microsoft"
    required>

<input
    type="submit"
    value="Search">

</form>

</div>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    $companyName = trim($_POST["companyName"]);

    $sql = "
        SELECT *
        FROM stockswatchlist
        WHERE CompanyName LIKE ?
    ";

    $stmt = $conn->prepare($sql);

    $searchValue = "%" . $companyName . "%";

    $stmt->bind_param("s", $searchValue);

    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0)
    {
        echo "<div class='tableContainer'>";

        echo "<table>";

        echo "<tr>
                <th>Stock ID</th>
                <th>Company Name</th>
                <th>Ticker Symbol</th>
                <th>Market Sector</th>
                <th>Current Price</th>
                <th>Purchase Price</th>
                <th>Shares Owned</th>
                <th>Dividend Yield</th>
                <th>Risk Level</th>
                <th>Date Added</th>
              </tr>";

        while ($row = $result->fetch_assoc())
        {
            echo "<tr>";

            echo "<td>" . $row["StockID"] . "</td>";
            echo "<td>" . htmlspecialchars($row["CompanyName"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["TickerSymbol"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["MarketSector"]) . "</td>";
            echo "<td>$" . number_format($row["CurrentPrice"], 2) . "</td>";
            echo "<td>$" . number_format($row["PurchasePrice"], 2) . "</td>";
            echo "<td>" . $row["SharesOwned"] . "</td>";
            echo "<td>" . number_format($row["DividendYield"], 2) . "%</td>";
            echo "<td>" . htmlspecialchars($row["RiskLevel"]) . "</td>";
            echo "<td>" . $row["DateAdded"] . "</td>";

            echo "</tr>";
        }

        echo "</table>";
        echo "</div>";
    }
    else
    {
        echo "<p class='error'>
                No matching records found.
              </p>";
    }

    $stmt->close();
}

$conn->close();

?>

<div class="footerLink">

<a href="GirmaIndex.php">
Return to Main Menu
</a>

</div>

</div>

</body>
</html>