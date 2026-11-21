<?php

/*
=========================================================
Name: Girma Dingeto
Course: CSD440-300O Server-Side Scripting (2271-DD)
Assignment:Module 7.2 PHP CGI Form Processing
Date:11/21/2026

Purpose:
Validate data submitted from GirmaForm.html and
display either a formatted results page or an
error page.

References:
1. https://www.geeksforgeeks.org/php/php-form-processing/
2. https://www.php.net/manual/en/reserved.variables.post.php
3. https://www.w3schools.com/php/php_form_validation.asp
=========================================================
*/

/* Redirect user if page is opened directly */
if ($_SERVER["REQUEST_METHOD"] != "POST")
{
    header("Location: GirmaForm.html");
    exit();
}

/* =====================================
   Retrieve Form Data
===================================== */

$fullName  = trim($_POST["fullName"]);
$age       = trim($_POST["age"]);
$email     = trim($_POST["email"]);
$birthDate = trim($_POST["birthDate"]);
$gpa       = trim($_POST["gpa"]);
$major     = trim($_POST["major"]);
$fulltime  = trim($_POST["fulltime"]);

/* =====================================
   Validation Array
===================================== */

$errors = array();

/* =====================================
   Full Name Validation
===================================== */

if (empty($fullName))
{
    $errors[] = "Full Name is required.";
}

/* =====================================
   Age Validation
===================================== */

if (empty($age))
{
    $errors[] = "Age is required.";
}
elseif (!filter_var($age, FILTER_VALIDATE_INT))
{
    $errors[] = "Age must be a valid whole number.";
}

/* =====================================
   Email Validation
===================================== */

if (empty($email))
{
    $errors[] = "Email Address is required.";
}
elseif (!filter_var($email, FILTER_VALIDATE_EMAIL))
{
    $errors[] = "Please enter a valid Email Address.";
}

/* =====================================
   Birth Date Validation
===================================== */

if (empty($birthDate))
{
    $errors[] = "Birth Date is required.";
}

/* =====================================
   GPA Validation
===================================== */

if (empty($gpa))
{
    $errors[] = "GPA is required.";
}
elseif (!is_numeric($gpa))
{
    $errors[] = "GPA must be numeric.";
}
elseif ($gpa < 0 || $gpa > 4.00)
{
    $errors[] = "GPA must be between 0.00 and 4.00.";
}

/* =====================================
   Major Validation
===================================== */

if (empty($major))
{
    $errors[] = "Major is required.";
}

/* =====================================
   Enrollment Status Validation
===================================== */

if (empty($fulltime))
{
    $errors[] = "Enrollment Status is required.";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Submission Results</title>

    <link rel="stylesheet" href="GirmaStyle.css">
</head>

<body>

<div class="container">

<?php if (!empty($errors)) : ?>

    <h1 class="error">Form Submission Errors</h1>

    <p>
        The following errors were found. Please correct
        them and resubmit the form.
    </p>

    <ul>
        <?php foreach ($errors as $error) : ?>
            <li><?php echo htmlspecialchars($error); ?></li>
        <?php endforeach; ?>
    </ul>

    <a href="GirmaForm.html" class="back-link">
        Return to the Form
    </a>

<?php else : ?>

    <h1 class="success">Form Successfully Submitted</h1>

    <p>
        Your information has been submitted successfully.
    </p>

    <table>

        <tr>
            <th>Field Name</th>
            <th>Submitted Value</th>
        </tr>

        <tr>
            <td>Full Name</td>
            <td><?php echo htmlspecialchars($fullName); ?></td>
        </tr>

        <tr>
            <td>Age</td>
            <td><?php echo htmlspecialchars($age); ?></td>
        </tr>

        <tr>
            <td>Email Address</td>
            <td><?php echo htmlspecialchars($email); ?></td>
        </tr>

        <tr>
            <td>Birth Date</td>
            <td><?php echo htmlspecialchars($birthDate); ?></td>
        </tr>

        <tr>
            <td>GPA</td>
            <td><?php echo htmlspecialchars($gpa); ?></td>
        </tr>

        <tr>
            <td>Major</td>
            <td><?php echo htmlspecialchars($major); ?></td>
        </tr>

        <tr>
            <td>Enrollment Status</td>
            <td><?php echo htmlspecialchars($fulltime); ?></td>
        </tr>

    </table>

    <br>

    <a href="GirmaForm.html" class="back-link">
        Submit Another Response
    </a>

<?php endif; ?>

</div>

</body>
</html>