
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "../Model/db.php";

$mydb = new mydb();
$conn = $mydb->openConn();

$user = [];
$updateMessage = "";

// Get Student ID from session
$studentid = $_SESSION['studentId'];


// Search user- Student ID
$user = $mydb->getUserById($conn, $studentid);


// Update user information
if (isset($_POST['update'])) {

    // Keep original Student ID
    $oldStudentId = $_SESSION['studentId'];

    $name = $_POST['fullName'];
    $studentid = $_POST['studentId'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $department = $_POST['department'];
    $club = $_POST['club'];
    $role = $_POST['position'];
    $password = $_POST['password'];

    // Keep existing password if empty
    if (empty($password)) {

        $password = $user['password'];

    } else {

        $password = password_hash($password, PASSWORD_DEFAULT);

    }


    // Call update function
    if ($mydb->updateUserById(
        $conn,
        $name,
        $studentid,
        $email,
        $phone,
        $department,
        $club,
        $role,
        $password,
        $oldStudentId
    )) {

        $updateMessage = "Profile updated successfully!";

        // Update session Student ID
        $_SESSION['studentId'] = $studentid;

        // Retrieve updated information
        $user = $mydb->getUserById($conn, $studentid);

        // Update other session information
        $_SESSION['fullName'] = $user['fullname'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['department'] = $user['department'];
        $_SESSION['club'] = $user['club'];

    } else {

        $updateMessage = "Unable to update profile!";

    }

}

$mydb->closeConn($conn);

?>
