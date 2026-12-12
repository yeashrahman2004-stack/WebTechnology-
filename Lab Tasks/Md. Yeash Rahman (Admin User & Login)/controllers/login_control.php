<?php
$usernameError = $passwordError = $categoryError = $hasError = "";

$username = $password = $userCategory = "";

if (isset($_POST["submit"])) {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $userCategory = $_POST["userCategory"] ?? "";

    if (empty($username)) {
        $usernameError = "Username or Email is required.";
        $hasError = 1;
    } elseif (strpos($username, "@") !== false &&
              !filter_var($username, FILTER_VALIDATE_EMAIL)) {
        $usernameError = "Please enter a valid email address.";
        $hasError = 1;
    }

    if (empty($password)) {
        $passwordError = "Password is required.";
        $hasError = 1;
    } elseif (strlen($password) < 6) {
        $passwordError = "Password must contain at least 6 characters.";
        $hasError = 1;
    }

    if (empty($userCategory)) {
        $categoryError = "Please select a user category.";
        $hasError = 1;
    } 
} elseif (!in_array($userCategory, [
    "Admin",
    "Event Coordinator",
    "Club Executive",
    "Student"
], true)) {
    $categoryError = "Invalid user category.";
    $hasError = 1;
}

    if (empty($hasError)) {
        header("Location: ../views/submit.php?form=login");
        exit();
    }

?>
