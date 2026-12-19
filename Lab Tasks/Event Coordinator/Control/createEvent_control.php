<?php
session_start();
include "../model/db.php";

$titleError=$descriptionError=$dateError=$clubError=$statusError=$hasError="";

if(isset($_POST["submit"])){
    $title=trim($_POST["title"] ?? "");
    $description=trim($_POST["description"] ?? "");
    $date= $_POST["date"] ?? "";
    $club=$_POST["club"] ?? "";
    $status=$_POST["status"] ?? "";

    /*name validation */
    
    if(empty($title)){
        $titleError="Please enter a title";
        $hasError=1;
    }

    /*description validation */
    
    if(empty($description)){
        $descriptionError="Please enter a description!";
        $hasError=1;
    }

     /*date validation */

     if(empty($date)){
        $dateError="Please select date";
        $hasError=1;
    }
    elseif(!strtotime($date)){
    $dateError="Invalid date";
    $hasError=1;
    }

    /*club validation */

     if(empty($club)){
        $clubError="Please select a department";
        $hasError=1;
    }
    elseif (!in_array($club, ["aiub_computer_club", "aiub_performing_arts_club", "aiub_photography_club", "aiub_social_welfare_club", "aiub_debate_club", "aiub_business_club","english_club"], true)) {
        $clubError = "Invalid department selection.";
        $hasError=1;
    }
    
    /*status validation */

     if(empty($status)){
        $statusError="Please select a event status";
        $hasError=1;
    }
    elseif (!in_array($status, ["upcoming", "ongoing", "completed"], true)) {
        $statusError = "Invalid status selection.";
        $hasError=1;
    }

    if (empty($hasError)) {

        $_SESSION["title"] = $title;
        $_SESSION["description"] = $description;
        $_SESSION["date"] = $date;
        $_SESSION["club"] = $club;
        $_SESSION["status"] = $status;

        $mydb = new mydb();
        $connobj= $mydb->openConn();

       if($mydb->insertEvent($connobj, "events", $title, $description, $date, $club, $status))
    {
        $mydb->closeConn($connobj);
        header("Location: ../view/coordinatorDashboard.php");
        exit();
    }
    else{
       echo $connobj->error;
       $mydb->closeConn($connobj);
    }
}
}

?>