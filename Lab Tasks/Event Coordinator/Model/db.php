<?php
class mydb
{
    function openConn()
    {
        return new mysqli("localhost", "root", "", "events");
    }

    //user registration
    function insertUser(
        $conn,
        $table,
        $name,
        $studentid,
        $email,
        $phone,
        $department,
        $club,
        $role,
        $password
    ) {
        $sql = "INSERT INTO $table (fullname,studentid,email,phone,
    department,club,role,password) VALUES ('$name','$studentid','$email','$phone',
    '$department','$club','$role','$password')";
        return $conn->query($sql);
    }


    //create events
    function insertEvent(
        $conn,
        $table,
        $title,
        $description,
        $date,
        $club,
        $status
    ) {
        $sql = "INSERT INTO $table (title, description, date, club, status)
        VALUES ('$title', '$description', '$date', '$club', '$status')";

        return $conn->query($sql);
    }

    //login 

    function checkLogin($conn, $table, $email, $password)
{
    $sql = "SELECT * FROM $table WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {

        $row = $result->fetch_assoc();

        echo "Email found!<br>";

        if (password_verify($password, $row["password"])) {
            echo "Password matched!";
            return true;
        }
    }

    return false;
}

    //get user by email

    function getUserByEmail($conn, $email)
    {
        $sql = "SELECT * FROM users WHERE email='$email'";

        $result = $conn->query($sql);

        return $result->fetch_assoc();
    }

    //all events
    function getAllEvents($conn, $table)
    {
        $sql = "SELECT * FROM $table";

        return $conn->query($sql);
    }


    //edit events by title
    function getEventByTitle($conn, $title)
    {
        $sql = "SELECT * FROM events WHERE title='$title'";

        $result = $conn->query($sql);

        return $result->fetch_assoc();
    }

    //search event by title

    function searchEvents($conn, $searchkey)
    {
        $sql = "SELECT * FROM events WHERE title LIKE '%$searchkey%'";

        return $conn->query($sql);
    } 


    // Update events
    function updateEventByTitle($conn, $table, $title, $description, $date, $club, $status, $oldTitle)
    {
        $sql = "UPDATE $table SET title='$title', description='$description',
        date='$date', club='$club', status='$status' WHERE title='$oldTitle'";

        return $conn->query($sql);
    }

    // Delete event by title
    function deleteEvent($conn, $title)
    {
       $sql = "DELETE FROM events WHERE title = '$title'";

    return $conn->query($sql);
    }



    // Get total events
    function getTotalEvents($conn)
    {
        $sql = "SELECT COUNT(*) AS total FROM events";
        $result = $conn->query($sql);
        return $result->fetch_assoc()['total'];
    }

    // Get upcoming events
    function getUpcomingEvents($conn)
    {
        $sql = "SELECT COUNT(*) AS total
            FROM events
            WHERE date >= CURDATE()";

        $result = $conn->query($sql);
        return $result->fetch_assoc()['total'];
    }

    // Get completed events
    function getCompletedEvents($conn)
    {
        $sql = "SELECT COUNT(*) AS total
            FROM events
            WHERE status = 'completed'";

        $result = $conn->query($sql);
        return $result->fetch_assoc()['total'];
    }

    //get ongoing events
    function getongoingEvents($conn)
    {
        $sql = "SELECT COUNT(*) AS total
            FROM events
            WHERE status = 'ongoing'";

        $result = $conn->query($sql);

        return $result->fetch_assoc()['total'];
    }

    //search users by studentid
    function getUserById($conn, $ID)
    {
        $sql = "SELECT * FROM users WHERE studentid='$ID'";

        $result = $conn->query($sql);

        return $result->fetch_assoc();
    }

    // Update users
    function updateUserById(
        $conn,
        $table,
        $name,
        $studentid,
        $email,
        $phone,
        $department,
        $club,
        $role,
        $password)
    {
        $sql = "UPDATE $table SET fullname='$name', studentid='$studentid',
        email='$email', phone='$phone', department='$department',
        club='$club', role='$role', password='$password' WHERE studentid='$studentid'";

        return $conn->query($sql);
    }


    function closeConn($conn)
    {
        $conn->close();
    }

}

?>