<?php

include "../model/db.php";

session_start();
header("Cache-Control: no-store");

if (!isset($_SESSION["csrf_token"]))
{
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$email = $resetError = "";

if (isset($_POST["reset"]))
{
    $email = $_POST["email"] ?? "";
    $recoveryPassword = $_POST["recovery_password"] ?? "";
    $newPassword = $_POST["new_password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    if (!is_string($email)) $email = "";

    $email = trim($email);

    if (!isset($_POST["csrf_token"]) ||
        !is_string($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"]))
    {
        $resetError = "Invalid request. Please reload the page.";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL))
    {
        $resetError = "Enter a valid email address.";
    }
    elseif (!is_string($recoveryPassword) ||
            strlen($recoveryPassword) < 12 || strlen($recoveryPassword) > 72 ||
            strpos($recoveryPassword, "\0") !== false)
    {
        $resetError = "Enter your saved recovery password.";
    }
    elseif (!is_string($newPassword) || !is_string($confirmPassword) ||
            strlen($newPassword) < 8 || strlen($newPassword) > 72 ||
                    strpos($newPassword, "\0") !== false)
    {
        $resetError = "New password must be between 8 and 72 bytes.";
    }
    elseif ($newPassword !== $confirmPassword)
    {
        $resetError = "Passwords do not match.";
    }
    else
    {
        $mydb = new mydb();
        $conobj = $mydb->openConn();

        $result = $mydb->getAdminByEmailForRecovery($conobj, $email);

        $resetError = "Email or recovery password is invalid.";

        if ($result && $result->num_rows == 1)
        {
            $row = $result->fetch_assoc();

            if (!empty($row["recovery_code"]) &&
                password_verify($recoveryPassword, $row["recovery_code"]))
            {
                $result = $mydb->resetPasswordByRecovery(
                    $conobj, $row["id"],
                    password_hash($newPassword, PASSWORD_DEFAULT),
                    $row["recovery_code"]
                );

                if ($result)
                {
                    $mydb->closeConn($conobj);
                    $_SESSION = array();
                    session_destroy();

                    header("Location: ../view/login.php?password_updated=1");
                    exit();
                }
            }
        }

        $mydb->closeConn($conobj);
    }
}

?>
