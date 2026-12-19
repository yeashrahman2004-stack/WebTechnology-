<?php

include "../model/db.php";

session_start();

if (!isset($_SESSION["id"]) ||
    !isset($_SESSION["userCategory"]) ||
    $_SESSION["userCategory"] != "Admin")
{
    header("Location: ../view/login.php");
    exit();
}

$mydb = new mydb();
$conobj = $mydb->openConn();

$result = $mydb->getUserByID($conobj, $_SESSION["id"]);

if (!$result || $result->num_rows != 1)
{
    $mydb->closeConn($conobj);
    header("Location: ../control/logout_control.php");
    exit();
}

$admin = $result->fetch_assoc();

if ($admin["status"] != "Approved" ||
    $admin["userCategory"] != "Admin" ||
    !isset($_SESSION["auth_version"]) ||
    (int)$_SESSION["auth_version"] != (int)$admin["auth_version"])
{
    $mydb->closeConn($conobj);
    header("Location: ../control/logout_control.php");
    exit();
}

if (!isset($_SESSION["csrf_token"]))
{
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

?>
