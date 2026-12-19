<?php

include "../Model/db.php";

$mydb = new mydb();
$conn = $mydb->openConn();

$event = [];
$updateMessage = "";

// Search event
if (isset($_GET['title'])) {

    $oldTitle = $_GET['title'];

    $event = $mydb->getEventByTitle($conn, $oldTitle);

}

// Update event
if (isset($_POST['update'])) {

    $oldTitle = $_POST['oldTitle'];

    $title = $_POST['title'];
    $description = $_POST['description'];
    $date = $_POST['date'];
    $club = $_POST['club'];
    $status = $_POST['status'];

    if ($mydb->updateEventByTitle(
        $conn,
        "events",
        $title,
        $description,
        $date,
        $club,
        $status,
        $oldTitle
    )) {

        header("Location: manageEvent.php");
        exit();

    } else {

        $updateMessage = "Unable to update event!";

    }
}

$mydb->closeConn($conn);

?>