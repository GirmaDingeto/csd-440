<?php
/****************************************************************************
 * Name: Girma Dingeto
 * Course: CSD440-300O Server-Side Scripting
 * Assignment: Module 9 - Form Page
 * Date: December 2026
 *
 * Purpose:
 * Allows users to add a new stock record to the stockswatchlist table.
 *
 * References:
 * https://www.php.net/manual/en/book.mysqli.php
 * https://www.php.net/manual/en/mysqli.quickstart.prepared-statements.php
 * https://www.w3schools.com/php/php_mysql_insert.asp
 ****************************************************************************/

include("GirmaConnection.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Girma Form Page</title>

<style>

body
{
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
}

.container
{
    width: 700px;
    margin: 25px auto;
    background-color: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0px 0px 10px gray;
}

h2
{
    text-align: center;
    color: navy;
}

label
{
    display: block;
    margin-top: 10px;
    font-weight: bold;
}

input
{
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    margin-bottom: 10px;
}

.submitButton
{
    background-color: navy;
    color: white;
    border: none;
    cursor: pointer;
}

.submitButton:hover
{
    background-color: green;
}

.success
{
    color: green;
    font-weight: bold;
}

.error
{
    color: red;
    font-weight: bold;
}

.menuLink
{
    display: inline-block;
    margin-top: 15px;
}

</style>

</head>

<body>

<div class="container">

<h2>Add New Stock Record</h2>

<form method="post">

<label>Company Name</label>
<input type="text"
       name="CompanyName"
       required>

<label>Ticker Symbol</label>
<input type="text"
       name="TickerSymbol"
       required>

<label>Market Sector</label>
<input type="text"
       name="MarketSector"
       required>

<label>Current Price</label>
<input type="number"
       step="0.01"
       name="CurrentPrice"
       required>

<label>Purchase Price</label>
<input type="number"
       step="0.01"
       name="PurchasePrice"
       required>

<label>Shares Owned</label>
<input type="number"
       name="SharesOwned"
       required>

<label>Dividend Yield</label>
<input type="number"
       step="0.01"
       name="DividendYield"
       required>

<label>Risk Level</label>
<input type="text"
       name="RiskLevel"
       required>

<label>Date Added</label>
<input type="date"
       name="DateAdded"
       required>

<input type="submit"
       class="submitButton"
       value="Add Stock Record">

</form>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    $companyName = trim($_POST["CompanyName"]);
    $tickerSymbol = trim($_POST["TickerSymbol"]);
    $marketSector = trim($_POST["MarketSector"]);
    $currentPrice = $_POST["CurrentPrice"];
    $purchasePrice = $_POST["PurchasePrice"];
    $sharesOwned = $_POST["SharesOwned"];
    $dividendYield = $_POST["DividendYield"];
    $riskLevel = trim($_POST["RiskLevel"]);
    $dateAdded = $_POST["DateAdded"];

    $sql = "
        INSERT INTO stockswatchlist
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
        (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sssddidss",
        $companyName,
        $tickerSymbol,
        $marketSector,
        $currentPrice,
        $purchasePrice,
        $sharesOwned,
        $dividendYield,
        $riskLevel,
        $dateAdded
    );

    if ($stmt->execute())
    {
        echo "<p class='success'>
                Record Added Successfully!
              </p>";
    }
    else
    {
        echo "<p class='error'>
                Error: " . $stmt->error . "
              </p>";
    }

    $stmt->close();
}

$conn->close();

?>

<br>

<a class="menuLink"
   href="GirmaIndex.php">
   Return to Main Menu
</a>

</div>

</body>
</html>