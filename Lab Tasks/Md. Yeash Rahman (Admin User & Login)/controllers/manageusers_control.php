<?php

include "../control/admin_auth_control.php";

$message = "";
$actionError = "";

if (isset($_SESSION["manageMessage"]))
{
    $message = $_SESSION["manageMessage"];
    unset($_SESSION["manageMessage"]);
}

if (isset($_POST["approve"]) || isset($_POST["delete"]))
{
    $id = (int)($_POST["id"] ?? 0);

    if (!isset($_POST["csrf_token"]) ||
        !is_string($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"]))
    {
        $actionError = "Invalid request. Please reload the page.";
    }
    elseif ($id <= 0 || $id == $admin["id"])
    {
        $actionError = "Invalid user selection.";
    }
    elseif (isset($_POST["approve"]))
    {
        $result = $mydb->approveUserByID($conobj, $id);

        if ($result)
        {
            $_SESSION["manageMessage"] = "Admin account approved successfully.";
        }
        else
        {
            $actionError = "Only a pending admin account can be approved.";
        }
    }
    elseif (isset($_POST["delete"]))
    {
        $result = $mydb->deleteUserByID($conobj, $id, $admin["id"]);

        if ($result)
        {
            $_SESSION["manageMessage"] = "User deleted successfully.";
        }
        else
        {
            $actionError = "User not found or protected from deletion.";
        }
    }

    if (empty($actionError))
    {
        $mydb->closeConn($conobj);

        header("Location: ../view/manageusers.php");
        exit();
    }
}

$users = $mydb->getAllUsers($conobj);

$mydb->closeConn($conobj);

?>
