<?php

include "../model/db.php";

session_start();

if (isset($_POST["login"])) {

    if (empty($_POST["email"])) {
        echo "Email cannot be empty";
    }
    elseif (empty($_POST["password"])) {
        echo "Password cannot be empty";
    }
    else {

        $mydb = new mydb();
        $conobj = $mydb->openConn();

        $result = $mydb->checkLogin(
            $conobj,
            "users",
            $_POST["email"],
            $_POST["password"]
        );


        if ($result === true) {

            $_SESSION["email"] = $_POST["email"];

            $user = $mydb->getUserByEmail($conobj, $_POST["email"]);

            $_SESSION["studentId"] = $user["studentid"];
            $_SESSION["fullName"] = $user["fullname"];
            $_SESSION["department"] = $user["department"];
            $_SESSION["club"] = $user["club"];

            $mydb->closeConn($conobj);

    header("Location: ../View/coordinatorDashboard.php");
    exit();
        }
        else {
            echo "Invalid email or password";
        }
    }
}

?>