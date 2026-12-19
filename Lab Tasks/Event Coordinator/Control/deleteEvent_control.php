<?php

include "../Model/db.php";

$mydb = new mydb();
$conn = $mydb->openConn();

if (isset($_POST['title'])) {

    $title = trim($_POST['title']);

    if ($mydb->deleteEvent($conn, $title)) {

        echo json_encode([
            "status" => "success",
            "message" => "Event deleted successfully!"
        ]);

    } else {

        echo json_encode([
            "status" => "error",
            "message" => "Unable to delete event!"
        ]);

    }

} else {

    echo json_encode([
        "status" => "error",
        "message" => "Event title is missing!"
    ]);

}

$mydb->closeConn($conn);

?>