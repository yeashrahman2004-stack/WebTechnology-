<?php

include "../control/admin_auth_control.php";

header("Cache-Control: no-store");

$passwordError = $recoveryMessage = "";

if (isset($_POST["change"]) || isset($_POST["set_recovery"]))
{
    $currentPassword = $_POST["current_password"] ?? "";

    if (!isset($_POST["csrf_token"]) ||
        !is_string($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"]))
    {
        $passwordError = "Invalid request. Please reload the page.";
    }
    elseif (!is_string($currentPassword) || $currentPassword == "")
    {
        $passwordError = "Please enter your current password.";
    }
    else
    {
        $result = $mydb->getAdminCredentialsByID($conobj, $admin["id"]);

        if (!$result || $result->num_rows != 1)
        {
            $passwordError = "Account not available.";
        }
        else
        {
            $row = $result->fetch_assoc();

            if (!password_verify($currentPassword, $row["password"]))
            {
                $passwordError = "Current password is incorrect.";
            }
            elseif (isset($_POST["set_recovery"]))
            {
                $recoveryPassword = $_POST["recovery_password"] ?? "";
                $confirmRecovery = $_POST["confirm_recovery"] ?? "";

                if (!is_string($recoveryPassword) || !is_string($confirmRecovery) ||
                    strlen($recoveryPassword) < 12 || strlen($recoveryPassword) > 72 ||
                    strpos($recoveryPassword, "\0") !== false)
                {
                    $passwordError = "Recovery password must be between 12 and 72 bytes.";
                }
                elseif ($recoveryPassword !== $confirmRecovery)
                {
                    $passwordError = "Recovery passwords do not match.";
                }
                elseif (password_verify($recoveryPassword, $row["password"]))
                {
                    $passwordError = "Recovery password must be different from your login password.";
                }
                else
                {
                    $result = $mydb->saveRecoveryPassword(
                        $conobj, $admin["id"],
                        password_hash($recoveryPassword, PASSWORD_DEFAULT),
                        $row["password"]
                    );

                    if ($result)
                    {
                        $recoveryMessage = "Recovery password saved successfully.";
                    }
                    else
                    {
                        $passwordError = "Recovery password could not be saved.";
                    }
                }
            }
            elseif (isset($_POST["change"]))
            {
                $newPassword = $_POST["new_password"] ?? "";
                $confirmPassword = $_POST["confirm_password"] ?? "";

                if (!is_string($newPassword) || !is_string($confirmPassword) ||
                    strlen($newPassword) < 8 || strlen($newPassword) > 72 ||
                    strpos($newPassword, "\0") !== false)
                {
                    $passwordError = "New password must be between 8 and 72 bytes.";
                }
                elseif ($newPassword !== $confirmPassword)
                {
                    $passwordError = "Passwords do not match.";
                }
                elseif (password_verify($newPassword, $row["password"]))
                {
                    $passwordError = "Choose a different password.";
                }
                else
                {
                    $result = $mydb->changePasswordByID(
                        $conobj, $admin["id"],
                        password_hash($newPassword, PASSWORD_DEFAULT),
                        $row["password"]
                    );

                    if ($result)
                    {
                        $mydb->closeConn($conobj);
                        $_SESSION = array();
                        session_destroy();

                        header("Location: ../view/login.php?password_updated=1");
                        exit();
                    }
                    else
                    {
                        $passwordError = "Password could not be changed.";
                    }
                }
            }
        }
    }
}

$mydb->closeConn($conobj);

?>
