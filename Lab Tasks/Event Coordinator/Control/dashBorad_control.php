<?php
session_start();
require_once "../Model/db.php";

// Check login
if (!isset($_SESSION["email"])) {
    header("Location: login.php");
    exit();
}

// Database connection
$mydb = new mydb();
$connobj = $mydb->openConn();

// Retrieve logged-in user's information
$user = $mydb->getUserByEmail($connobj, $_SESSION["email"]);

if (!$user) {
    session_destroy();
    header("Location: login.php");
    exit();
}

// User details
$fullName = $user["fullname"];
$studentId = $user["studentid"];
$email = $user["email"];
$department = $user["department"];
$club = $user["club"];
$role = $user["role"];

$mydb = new mydb();
$conn = $mydb->openConn();

$totalEvents = $mydb->getTotalEvents($conn);

$upcomingEvents = $mydb->getUpcomingEvents($conn);

$completedEvents = $mydb->getCompletedEvents($conn);

$ongoingEvents = $mydb->getongoingEvents($conn);

$mydb->closeConn($conn);

?>