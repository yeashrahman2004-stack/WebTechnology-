<?php

include "../control/admin_auth_control.php";

$totalUsers = $mydb->countUsers($conobj);

$totalAdmins = $mydb->countUsers($conobj, "Admin");

$totalStudents = $mydb->countUsers($conobj, "Student");

$totalExecutives = $mydb->countUsers($conobj, "Club Executive");

$totalCoordinators = $mydb->countUsers($conobj, "Event Coordinator");

$pendingAdmins = $mydb->countPendingAdmins($conobj);

$mydb->closeConn($conobj);

?>
