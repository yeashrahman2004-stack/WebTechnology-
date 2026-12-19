<?php

include "../control/admin_auth_control.php";

header("Content-Type: application/json; charset=UTF-8");

$users = array();

if (isset($_GET["searchkey"]) && is_string($_GET["searchkey"]))
{
    $name = trim($_GET["searchkey"]);

    if (!empty($name))
    {
        $result = $mydb->searchUserByName($conobj, $name);

        if ($result && $result->num_rows > 0)
        {
            while ($row = $result->fetch_assoc())
            {
                $users[] = $row;
            }
        }
    }
}

$mydb->closeConn($conobj);

echo json_encode($users);

?>
