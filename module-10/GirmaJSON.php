<?php
/*************************************************************************
 * Name: Girma Dingeto
 * Date: December 11, 2026
 * Course: CSD440-300O Server-Side Scripting (2271-DD)
 * Assignment: Module10.2 PHP JSON Encoding Form Application
 *
 * Purpose:
 * Collect student registration information from a form,
 * validate the data, convert it into JSON format using
 * json_encode(), and display the formatted JSON data.
 * Test the program output under different scenarios
 *
 * References:
 * https://www.php.net/manual/en/function.json-encode.php
 * https://www.php.net/manual/en/reserved.variables.post.php
 * https://developer.mozilla.org/en-US/docs/Learn/JavaScript/Objects/JSON
 * https://www.w3schools.com/php/php_forms.asp
 *************************************************************************/

// Variable used to hold error messages
$errorMessage = "";

// Variable used to hold JSON output
$jsonResult = "";

// Check whether the form has been submitted
if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    /********************************************************
     * Retrieve and clean form input data
     ********************************************************/

    $studentID = trim($_POST["studentID"]);
    $firstName = trim($_POST["firstName"]);
    $lastName = trim($_POST["lastName"]);
    $emailAddress = trim($_POST["emailAddress"]);
    $phoneNumber = trim($_POST["phoneNumber"]);
    $major = trim($_POST["major"]);
    $academicYear = trim($_POST["academicYear"]);
    $gpa = trim($_POST["gpa"]);
    $favoriteCourse = trim($_POST["favoriteCourse"]);

    /********************************************************
     * Verify all required fields contain data
     ********************************************************/

    if (
        empty($studentID) ||
        empty($firstName) ||
        empty($lastName) ||
        empty($emailAddress) ||
        empty($phoneNumber) ||
        empty($major) ||
        empty($academicYear) ||
        empty($gpa) ||
        empty($favoriteCourse)
    )
    {
        $errorMessage =
            "ERROR: One or more required fields are missing. Please complete all fields.";
    }
    else
    {
        /****************************************************
         * Create associative array
         ****************************************************/

        $studentData = array(
            "Student ID" => $studentID,
            "First Name" => $firstName,
            "Last Name" => $lastName,
            "Email Address" => $emailAddress,
            "Phone Number" => $phoneNumber,
            "Major" => $major,
            "Academic Year" => $academicYear,
            "GPA" => $gpa,
            "Favorite Course" => $favoriteCourse
        );

        /****************************************************
         * Convert associative array to JSON format
         ****************************************************/

        $jsonResult = json_encode(
            $studentData,
            JSON_PRETTY_PRINT
        );

        /****************************************************
         * Check whether JSON encoding succeeded
         ****************************************************/

        if ($jsonResult === false)
        {
            $errorMessage =
                "ERROR: The data could not be converted into JSON format.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">

<title>Student Registration JSON Application</title>

<style>

body
{
    font-family: Arial, Helvetica, sans-serif;
    background-color: #eef2f7;
}

.container
{
    width: 850px;
    margin: 25px auto;
    background-color: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 0 12px gray;
}

h1
{
    text-align: center;
    color: darkblue;
}

label
{
    font-weight: bold;
    display: block;
    margin-top: 12px;
}

input
{
    width: 100%;
    padding: 8px;
    margin-top: 5px;
}

.submitButton
{
    background-color: darkblue;
    color: white;
    border: none;
    padding: 12px 18px;
    margin-top: 20px;
    cursor: pointer;
}

.submitButton:hover
{
    background-color: royalblue;
}

.successBox
{
    background-color: #d4edda;
    color: #155724;
    padding: 15px;
    margin-top: 20px;
    border-radius: 5px;
}

.errorBox
{
    background-color: #f8d7da;
    color: #721c24;
    padding: 15px;
    margin-top: 20px;
    border-radius: 5px;
}

pre
{
    background-color: #f5f5f5;
    padding: 15px;
    border-radius: 5px;
    overflow-x: auto;
}

</style>

</head>

<body>

<div class="container">

<h1>Student Registration JSON Application</h1>

<form method="post">

    <label>Student ID</label>
    <input type="text" name="studentID">

    <label>First Name</label>
    <input type="text" name="firstName">

    <label>Last Name</label>
    <input type="text" name="lastName">

    <label>Email Address</label>
    <input type="email" name="emailAddress">

    <label>Phone Number</label>
    <input type="text" name="phoneNumber">

    <label>Major</label>
    <input type="text" name="major">

    <label>Academic Year</label>
    <input type="text" name="academicYear">

    <label>GPA</label>
    <input type="text" name="gpa">

    <label>Favorite Course</label>
    <input type="text" name="favoriteCourse">

    <br>

    <input
        type="submit"
        value="Convert To JSON"
        class="submitButton">

</form>

<?php

/************************************************************
 * Display error message when validation fails
 ************************************************************/
if (!empty($errorMessage))
{
    echo "<div class='errorBox'>";
    echo "<strong>$errorMessage</strong>";
    echo "</div>";
}

/************************************************************
 * Display JSON results when successful
 ************************************************************/
if (!empty($jsonResult))
{
    echo "<div class='successBox'>";
    echo "<h2>JSON Encoded Output</h2>";
    echo "<pre>"
         . htmlspecialchars($jsonResult)
         . "</pre>";
    echo "</div>";
}

?>

</div>

</body>
</html>