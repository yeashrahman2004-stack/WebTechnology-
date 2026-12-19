<?php

include "../model/db.php";

$mydb = new mydb();
$conobj = $mydb->openConn();

if (isset($_GET["searchkey"])) {

    $searchdata = trim($_GET["searchkey"]);

    if ($searchdata == "") {
        $result = $mydb->getAllEvents($conobj, "events");
    } else {
        $result = $mydb->searchEvents($conobj, $searchdata);
    }

    if (!$result) {
        echo json_encode([
            "status" => "error",
            "message" => $conobj->error
        ]);
        exit();
    }

    $events = [];

    while ($row = $result->fetch_assoc()) {
        $events[] = $row;
    }

    echo json_encode($events);
}

$mydb->closeConn($conobj);

?>