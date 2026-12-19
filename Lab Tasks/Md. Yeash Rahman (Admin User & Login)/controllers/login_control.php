<?php

include "../model/db.php";

session_start();

$usernameError = $passwordError = $categoryError = $hasError = "";
$loginError = $loginNotice = "";

$username = $password = $userCategory = "";

if (isset($_COOKIE["remember_username"]))
{
    $username = $_COOKIE["remember_username"];
}

if (isset($_GET["password_updated"]))
{
    $loginNotice = "Password updated. Please log in with your new password.";
}

if (isset($_POST["submit"]))
{
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $userCategory = $_POST["userCategory"] ?? "";

    if (empty($username))
    {
        $usernameError = "Username or Email is required.";
        $hasError = 1;
    }
    elseif (strpos($username, "@") !== false &&
            !filter_var($username, FILTER_VALIDATE_EMAIL))
    {
        $usernameError = "Please enter a valid email address.";
        $hasError = 1;
    }

    if (empty($password))
    {
        $passwordError = "Password is required.";
        $hasError = 1;
    }
    elseif (strlen($password) < 6)
    {
        $passwordError = "Password must contain at least 6 characters.";
        $hasError = 1;
    }

    if (empty($userCategory))
    {
        $categoryError = "Please select a user category.";
        $hasError = 1;
    }
    elseif (!in_array($userCategory, [
        "Admin", "Event Coordinator", "Club Executive", "Student"
    ], true))
    {
        $categoryError = "Invalid user category.";
        $hasError = 1;
    }

    if (empty($hasError))
    {
        $mydb = new mydb();
        $conobj = $mydb->openConn();

        $result = $mydb->checkLogin($conobj, $username, $password, $userCategory);

        $mydb->closeConn($conobj);

        if ($result === false)
        {
            $loginError = "Invalid login information.";
        }
        elseif ($result["status"] != "Approved")
        {
            $loginError = "Your account is not approved yet.";
        }
        elseif ($result["userCategory"] == "Admin")
        {
            session_regenerate_id(true);
            $_SESSION = array();

            $_SESSION["id"] = $result["id"];
            $_SESSION["name"] = $result["name"];
            $_SESSION["email"] = $result["email"];
            $_SESSION["userCategory"] = $result["userCategory"];
            $_SESSION["auth_version"] = $result["auth_version"];

            if (isset($_POST["remember"]))
            {
                setcookie("remember_username", $username, time()+604800);
            }
            else
            {
                setcookie("remember_username", "", time()-3600);
            }

            header("Location: ../view/admin_dashboard.php");
            exit();
        }
        else
        {
            $loginError = "Dashboard is not available yet.";
        }
    }
}

?>
