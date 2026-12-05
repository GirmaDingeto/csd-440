<?php
/****************************************************************************
 * Name: Girma Dingeto
 * Course: CSD440-300O Server-Side Scripting
 * Assignment: Module 9 - MySQLi Database Application
 * Date: December 2026
 *
 * Purpose:
 * Main navigation page for the StocksWatchlist database application.
 *
 * References:
 * https://www.php.net/manual/en/book.mysqli.php
 * https://www.php.net/manual/en/mysqli.quickstart.prepared-statements.php
 * https://www.w3schools.com/php/php_mysql_intro.asp
 ****************************************************************************/
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Girma Index Page</title>

<style>

body
{
    font-family: Arial, Helvetica, sans-serif;
    background-color: #f4f6f9;
    margin: 0;
    padding: 0;
}

.container
{
    width: 600px;
    margin: 80px auto;
    background-color: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0px 0px 15px rgba(0,0,0,0.15);
    text-align: center;
}

h1
{
    color: navy;
    margin-bottom: 10px;
}

p
{
    color: #555;
    margin-bottom: 25px;
}

a
{
    display: block;
    width: 300px;
    margin: 15px auto;
    padding: 15px;
    text-decoration: none;
    background-color: navy;
    color: white;
    border-radius: 5px;
    font-size: 16px;
    font-weight: bold;
}

a:hover
{
    background-color: green;
}

</style>

</head>

<body>

<div class="container">

<h1>StocksWatchlist Database</h1>

<p>Select an option below:</p>

<a href="GirmaQuery.php">
Search Stock Records
</a>

<a href="GirmaForm.php">
Add New Stock Record
</a>

</div>

</body>

</html>