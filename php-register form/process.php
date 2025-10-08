<?php
$name = $email = $password = $confirmPass = $number = "";
$nameErr = $emailErr = $passErr = $confirmErr = $numberErr = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["fullName"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirmPass = $_POST["confirmPass"];
    $number = trim($_POST["number"]);

    $hasError = false;

    if (!preg_match("/^[A-Za-z\s]+$/", $name)) {
        $nameErr = "Only letters and spaces allowed.";
        $hasError = true;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Invalid email format.";
        $hasError = true;
    }

    if (strlen($password) <= 6) {
        $passErr = "Password must be more than 6 characters.";
        $hasError = true;
    }


    if ($password !== $confirmPass) {
        $confirmErr = "Passwords do not match.";
        $hasError = true;
    }

    if (!preg_match("/^\d{11}$/", $number)) {
        $numberErr = "Phone number must be 11 digits.";
        $hasError = true;
    }

    if (!$hasError) {
        $success = "Registration successful!";
        $name = $email = $password = $confirmPass = $number = "";
    }
}
?>



